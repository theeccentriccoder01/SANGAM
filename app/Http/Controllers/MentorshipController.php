<?php

namespace App\Http\Controllers;

use App\Models\MentorshipProgram;
use App\Models\MentorshipRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class MentorshipController extends Controller
{
    // Lightweight cache versioning to invalidate listings after mutations
    private function cacheVersion(): int
    {
        return (int) (Cache::get('mentorship:ver') ?? 1);
    }

    private function bumpCacheVersion(): void
    {
        if (!Cache::has('mentorship:ver')) {
            Cache::forever('mentorship:ver', 1);
        } else {
            // increment returns int|bool depending on driver; fallback to setting if needed
            $new = Cache::increment('mentorship:ver');
            if (!$new) {
                Cache::forever('mentorship:ver', ((int) $this->cacheVersion()) + 1);
            }
        }
    }
    // Mentor view: list own programs and creation form
    public function mentorIndex()
    {
        $user = Auth::user();
        $programs = MentorshipProgram::where('mentor_id', $user->id)
            ->withCount([
                'requests as accepted_count' => function($q){ $q->where('status','accepted'); },
                'requests as pending_count' => function($q){ $q->where('status','pending'); },
            ])
            ->orderByDesc('created_at')->get();
        $incoming = MentorshipRequest::whereIn('program_id', $programs->pluck('id'))
            ->where('status','pending')
            ->with('student:id,name,profile_picture')
            ->orderByDesc('created_at')->get();
        // Separate approved vs pending programs for UI
        $approvedPrograms = $programs->where('status','approved');
        $pendingPrograms = $programs->where('status','pending');
        return view('mentorship.mentor', compact('user','approvedPrograms','pendingPrograms','incoming'));
    }

    public function storeProgram(Request $request)
    {
        $user = Auth::user();
        $this->authorizeMentor($user);
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string','max:2000'],
            'faculty' => ['nullable','string','max:255'],
            'topic' => ['nullable','string','max:255'],
            'mode' => ['required','in:Online,On-campus,Both'],
            'duration_weeks' => ['nullable','integer','min:1','max:52'],
            'hours_per_week' => ['nullable','integer','min:1','max:40'],
            'capacity' => ['nullable','integer','min:1','max:500'],
            'tags' => ['nullable'], // allow array or string
            'tags.*' => ['sometimes','string','max:30'],
        ]);
        // Normalize tags: support comma-separated string or array
        $tags = null;
        if ($request->has('tags')) {
            $incoming = $request->input('tags');
            if (is_string($incoming)) {
                $tags = collect(explode(',', $incoming))->map(fn($t)=>trim($t))->filter()->values()->all();
            } elseif (is_array($incoming)) {
                $tags = collect($incoming)->map(fn($t)=>is_string($t)?trim($t):$t)->filter()->values()->all();
            }
        }
        $program = MentorshipProgram::create([
            'mentor_id' => $user->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'faculty' => $data['faculty'] ?? null,
            'topic' => $data['topic'] ?? null,
            'mode' => $data['mode'],
            'duration_weeks' => $data['duration_weeks'] ?? null,
            'hours_per_week' => $data['hours_per_week'] ?? null,
            'capacity' => $data['capacity'] ?? null,
            'tags' => $tags,
            'status' => 'pending',
        ]);
        // New program affects listings; bump version to invalidate caches
        $this->bumpCacheVersion();
        return redirect()->route('mentorship.mentor')->with('success', 'Program submitted for approval.');
    }

    public function listPrograms()
    {
        // Students view: only approved programs; hide those already requested/accepted by the student
        $userId = Auth::id();
        $page = (int) request()->get('page', 1);
        $ver = $this->cacheVersion();
        $programs = Cache::remember("mentorship:v{$ver}:available:user:" . ($userId ?? 'guest') . ":page:$page", 60, function () use ($userId) {
            return MentorshipProgram::where('status','approved')->open()
            ->when($userId, function($q) use($userId){
                $q->whereDoesntHave('requests', function($sub) use($userId){
                    $sub->where('student_id', $userId)
                        ->whereIn('status', ['pending','accepted']);
                });
            })
            ->with(['mentor:id,name,profile_picture'])
            ->withCount(['requests as accepted_count' => function($r){ $r->where('status','accepted'); }])
            ->orderByDesc('created_at')
            ->paginate(8, ['id','mentor_id','title','duration_weeks','hours_per_week','capacity','tags','created_at']);
        });

        // Accepted programs for this student ("Your Programs")
        $myPrograms = Cache::remember("mentorship:v{$ver}:my-programs:user:" . ($userId ?? 'guest'), 60, function () use ($userId) {
            return MentorshipProgram::whereHas('requests', function($r) use($userId){
                $r->where('student_id', $userId)->where('status','accepted');
            })
            ->with(['mentor:id,name,profile_picture'])
            ->withCount(['requests as cohort_size' => function($r){ $r->where('status','accepted'); }])
            ->orderByDesc('created_at')
            ->get(['id','mentor_id','title','duration_weeks','hours_per_week','is_closed','created_at']);
        });

        // Pending requests for this student
        $myPending = Cache::remember("mentorship:v{$ver}:my-pending:user:" . ($userId ?? 'guest'), 30, function () use ($userId) {
            return MentorshipRequest::where('student_id', $userId)
            ->where('status','pending')
            ->with(['program' => function($q){ $q->select('id','title','mentor_id','created_at')->with('mentor:id,name,profile_picture'); }])
            ->orderByDesc('created_at')
            ->get();
        });

        return view('mentorship.student', compact('programs','myPrograms','myPending'));
    }

    public function requestProgram(MentorshipProgram $program, Request $request)
    {
        $student = Auth::user();
        abort_unless(strtolower((string)$student->user_type) === 'student', 403);
        abort_unless($program->status === 'approved', 403);
        $data = $request->validate(['note' => ['nullable','string','max:1000']]);
        $req = MentorshipRequest::firstOrCreate([
            'program_id' => $program->id,
            'student_id' => $student->id,
        ], [
            'note' => $data['note'] ?? null,
            'status' => 'pending',
        ]);
        // Requests affect availability/pending lists; bump cache version
        $this->bumpCacheVersion();
        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'status' => $req->wasRecentlyCreated ? 'created' : 'exists',
                'message' => 'Request sent to mentor. Please wait for approval.'
            ]);
        }
        return back()->with('success', 'Request sent to mentor. Please wait for approval.');
    }

    public function respondRequest(MentorshipRequest $requestModel, Request $request)
    {
        $mentor = Auth::user();
        $this->authorizeMentor($mentor);
        abort_unless($requestModel->program && $requestModel->program->mentor_id === $mentor->id, 403);
        // Normalize possible duplicated 'action' inputs from FormData
        $rawAction = $request->input('action');
        if (is_array($rawAction)) {
            $request->merge(['action' => end($rawAction)]);
        }
        $action = $request->validate(['action' => ['required','in:accept,reject']]);
        $requestModel->status = $action['action'] === 'accept' ? 'accepted' : 'rejected';
        $requestModel->responded_at = now();
        $requestModel->save();
        // Affects student and availability listings; bump cache version
        $this->bumpCacheVersion();
        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            return response()->json(['ok' => true, 'newStatus' => $requestModel->status], 200);
        }
        return back()->with('success', 'Request ' . $requestModel->status . '.');
    }

    private function authorizeMentor($user): void
    {
        abort_unless(in_array(strtolower((string)$user->user_type), ['faculty','alumni'], true), 403);
    }

    public function studentProgramShow(MentorshipProgram $program)
    {
        $student = Auth::user();
        abort_unless(strtolower((string)$student->user_type) === 'student', 403);
        // ensure student is accepted in this program
        abort_unless($program->requests()->where('student_id', $student->id)->where('status','accepted')->exists(), 403);
        $program->load(['mentor:id,name,profile_picture']);
        $program->loadCount(['requests as cohort_size' => fn($q)=>$q->where('status','accepted')]);
        $peers = $program->requests()->where('status','accepted')->with('student:id,name,profile_picture,current_city,department,current_course')->limit(12)->get();
        return view('mentorship.student_program_show', compact('program','peers'));
    }

    // ============= Mentor Management =============
    public function editProgram(MentorshipProgram $program)
    {
        $mentor = Auth::user();
        $this->authorizeMentor($mentor);
        abort_unless($program->mentor_id === $mentor->id, 403);
        return view('mentorship.program_edit', compact('program'));
    }

    public function updateProgram(MentorshipProgram $program, Request $request)
    {
        $mentor = Auth::user();
        $this->authorizeMentor($mentor);
        abort_unless($program->mentor_id === $mentor->id, 403);
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string','max:2000'],
            'faculty' => ['nullable','string','max:255'],
            'topic' => ['nullable','string','max:255'],
            'mode' => ['required','in:Online,On-campus,Both'],
            'duration_weeks' => ['nullable','integer','min:1','max:52'],
            'hours_per_week' => ['nullable','integer','min:1','max:40'],
            'capacity' => ['nullable','integer','min:1','max:500'],
            'tags' => ['nullable'],
            'tags.*' => ['sometimes','string','max:30'],
        ]);
        // normalize tags
        $tags = null;
        if ($request->has('tags')) {
            $incoming = $request->input('tags');
            if (is_string($incoming)) {
                $tags = collect(explode(',', $incoming))->map(fn($t)=>trim($t))->filter()->values()->all();
            } elseif (is_array($incoming)) {
                $tags = collect($incoming)->map(fn($t)=>is_string($t)?trim($t):$t)->filter()->values()->all();
            }
        }
        $program->fill(array_merge($data, ['tags' => $tags]));
        // If program was rejected and updated, allow re-submit by setting status back to pending
        if ($program->isDirty()) {
            if ($program->status === 'rejected') {
                $program->status = 'pending';
                $program->approved_at = null;
                $program->approved_by = null;
            }
        }
        $program->save();
        // Program changes may impact listings; bump cache version
        $this->bumpCacheVersion();
        return redirect()->route('mentorship.mentor')->with('success', 'Program updated.');
    }

    public function programStudents(MentorshipProgram $program)
    {
        $mentor = Auth::user();
        $this->authorizeMentor($mentor);
        abort_unless($program->mentor_id === $mentor->id, 403);
        // Avoid selecting non-existent columns (e.g., 'course'); load safe subset
        $accepted = $program->requests()
            ->where('status','accepted')
            ->with('student:id,name,profile_picture,department,current_city')
            ->get();
        $pending = $program->requests()
            ->where('status','pending')
            ->with('student:id,name,profile_picture,department,current_city')
            ->get();
        return view('mentorship.program_students', compact('program','accepted','pending'));
    }

    public function programShow(MentorshipProgram $program)
    {
        $mentor = Auth::user();
        $this->authorizeMentor($mentor);
        abort_unless($program->mentor_id === $mentor->id, 403);
        $program->loadCount([
            'requests as accepted_count' => fn($q)=>$q->where('status','accepted'),
            'requests as pending_count' => fn($q)=>$q->where('status','pending'),
        ]);
        $accepted = $program->requests()->where('status','accepted')->with('student:id,name,profile_picture,department,current_city')->get();
        $pending = $program->requests()->where('status','pending')->with('student:id,name,profile_picture,department,current_city')->get();
        return view('mentorship.program_show', compact('program','accepted','pending'));
    }

    public function closeProgram(MentorshipProgram $program, Request $request)
    {
        $mentor = Auth::user();
        $this->authorizeMentor($mentor);
        abort_unless($program->mentor_id === $mentor->id, 403);
        $program->is_closed = true;
        $program->closed_at = now();
        $program->save();
        // Closing hides from student listings; bump cache version
        $this->bumpCacheVersion();
        // Students listing already filters by open() scope
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => true]);
        }
        return back()->with('success', 'Program closed. It is no longer visible to students.');
    }

    public function destroyProgram(MentorshipProgram $program, Request $request)
    {
        $mentor = Auth::user();
        $this->authorizeMentor($mentor);
        abort_unless($program->mentor_id === $mentor->id, 403);
        // Deleting will cascade and remove requests due to FK cascadeOnDelete
        $program->delete();
        // Removal affects listings; bump cache version
        $this->bumpCacheVersion();
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => true]);
        }
        return redirect()->route('mentorship.mentor')->with('success', 'Program deleted.');
    }

    public function studentMiniProfile(\App\Models\User $student)
    {
        $mentor = Auth::user();
        $this->authorizeMentor($mentor);
        // Only expose safe subset
        return response()->json([
            'id' => $student->id,
            'name' => $student->name,
            'avatar' => $student->profile_picture_url,
            'department' => $student->department,
            'course' => $student->current_course ?? $student->course,
            'current_city' => $student->current_city,
            'bio' => $student->bio ? \Illuminate\Support\Str::limit(strip_tags($student->bio), 240) : null,
        ]);
    }
}
