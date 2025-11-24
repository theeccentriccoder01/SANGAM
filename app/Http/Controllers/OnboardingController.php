<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class OnboardingController extends Controller
{
    /**
     * Show the single-page onboarding UI.
     */
    public function show()
    {
    /** @var User $user */
    $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        // Prepare a lightweight user payload for the frontend to consume
        $onboardingUser = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'user_type' => $user->user_type,
            'registration_number' => $user->registration_number,
            'student_id' => $user->student_id,
            'course' => $user->course ?? $user->current_course,
            'year_of_study' => $user->year_of_study,
            'graduation_year' => $user->graduation_year ?? $user->year_of_graduation,
            'department' => $user->department,
            'job_title' => $user->job_title ?? $user->current_position,
            'current_company' => $user->current_company ?? $user->company_name,
            'location' => $user->location ?? $user->current_city,
            'phone_number' => $user->phone_number,
            'profile_picture_url' => $user->profile_picture_url,
            'date_of_birth' => optional($user->date_of_birth)->format('Y-m-d'),
            'bio' => $user->bio,
            'mentorship_profile' => $user->mentorship_profile,
            'willing_to_mentor' => (bool) $user->willing_to_mentor,
        ];

        return view('onboarding', compact('user', 'onboardingUser'));
    }

    /**
     * Step 2: Set/Change password
     */
    public function setPassword(Request $request)
    {
        $request->validate([
            'password' => ['required','string','min:8','regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
            'password_confirmation' => ['required','same:password'],
        ], [
            'password.regex' => 'Password must include at least one letter and one number.',
        ]);

        // Retrieve a concrete Eloquent model instance for static analysis and safety
        $user = User::query()->findOrFail(Auth::id());
        $user->password = Hash::make($request->input('password'));

        // track step
        $completed = $user->onboarding_steps ?? [];
        $completed[] = 'password';
        $user->onboarding_steps = array_values(array_unique($completed));
        $user->save();

        return response()->json(['success' => true]);
    }

    /**
     * Step 3: Save profile information (and mentorship if provided)
     */
    public function saveProfile(Request $request)
    {
        // Retrieve a concrete Eloquent model instance for static analysis and safety
        $user = User::query()->findOrFail(Auth::id());

        $baseRules = [
            'first_name' => ['required','string','max:100'],
            'middle_name' => ['nullable','string','max:100'],
            'last_name' => ['required','string','max:100'],
            'email' => ['required','email', Rule::unique('users','email')->ignore($user->id)],
            'date_of_birth' => ['nullable','date','before:'.now()->subYears(13)->format('Y-m-d')],
            'bio' => ['nullable','string','max:1000'],
            'user_type' => ['nullable','in:student,faculty,alumni'],
            'location' => ['nullable','string','max:255'],
            'phone_number' => ['nullable','string','max:20'],
        ];

        // Type-specific rules
        $type = $request->input('user_type') ?: $user->user_type;
        if ($type === 'faculty') {
            $baseRules = array_merge($baseRules, [
                'department' => ['required','string','max:255'],
                'title' => ['required','string','max:255'],
            ]);
        } elseif ($type === 'alumni') {
            $baseRules = array_merge($baseRules, [
                'graduation_year' => ['required','digits:4','integer','min:1950','max:'.(date('Y')+1)],
                'occupation' => ['required','string','max:255'],
            ]);
        }

        // Student specific (optional but accepted)
        if ($type === 'student') {
            $baseRules = array_merge($baseRules, [
                'current_course' => ['nullable','string','max:255'],
            ]);
        }

        // Mentorship (only validated if enroll=yes)
        if (in_array($type, ['faculty','alumni'], true) && $request->boolean('enroll_mentor')) {
            $baseRules = array_merge($baseRules, [
                'mentor_expertise' => ['required','string','max:255'],
                'mentor_years' => ['required','integer','min:0'],
                'mentor_mode' => ['required','string','in:Online,On-campus,Both'],
                'mentor_availability' => ['required','string','max:255'],
                'mentor_linkedin' => ['nullable','url'],
                'mentor_bio' => ['nullable','string','max:1000'],
                'mentor_coc' => ['accepted'],
            ]);
        }

        $data = $request->validate($baseRules);

    // Assemble full name and persist structured name parts into onboarding_meta
    $first = trim($data['first_name'] ?? '');
    $middle = trim($data['middle_name'] ?? '');
    $last = trim($data['last_name'] ?? '');
    $fullName = trim($first.' '.($middle ? ($middle.' ') : '').$last);

        // Fill core fields
        $user->name = $fullName;
        $user->email = $data['email'];
        $user->date_of_birth = $data['date_of_birth'] ?? null;
        $user->bio = $data['bio'] ?? null;
    $user->user_type = $type ?: $user->user_type;
    $user->location = $data['location'] ?? $user->location;
    $user->phone_number = $data['phone_number'] ?? $user->phone_number;

        if ($type === 'faculty') {
            $user->department = $data['department'] ?? null;
            $user->job_title = $data['title'] ?? null;
        } elseif ($type === 'alumni') {
            $user->graduation_year = $data['graduation_year'] ?? null;
            $user->current_position = $data['occupation'] ?? null;
        } elseif ($type === 'student') {
            $user->current_course = $data['current_course'] ?? ($request->input('course') ?? null);
            // Maintain legacy 'course' only if the column exists (avoid SQL errors)
            if (Schema::hasColumn('users', 'course')) {
                $user->course = $user->current_course;
            }
        }

        // Persist structured name parts in onboarding_meta
        $meta = $user->onboarding_meta ?? [];
        $meta['name_parts'] = [
            'first_name' => $first,
            'middle_name' => $middle,
            'last_name' => $last,
        ];
        $user->onboarding_meta = $meta;

        // Mentorship JSON blob (if provided)
        if (in_array($type, ['faculty','alumni'], true)) {
            $enrolled = $request->boolean('enroll_mentor');
            $user->willing_to_mentor = $enrolled;
            if ($enrolled) {
                $user->mentorship_profile = [
                    'expertise' => $request->input('mentor_expertise'),
                    'years' => (int) $request->input('mentor_years'),
                    'mode' => $request->input('mentor_mode'),
                    'availability' => $request->input('mentor_availability'),
                    'linkedin' => $request->input('mentor_linkedin'),
                    'bio' => $request->input('mentor_bio'),
                    'coc' => (bool) $request->boolean('mentor_coc'),
                ];
            } else {
                $user->mentorship_profile = null;
            }
        }

        // Track onboarding
        $completed = $user->onboarding_steps ?? [];
        foreach (['profile'] as $step) { $completed[] = $step; }
        $user->onboarding_steps = array_values(array_unique($completed));
        $user->profile_completion_percentage = $user->calculateProfileCompletion();

        $user->save();

        return response()->json(['success' => true]);
    }

    /**
     * Upload profile picture separate endpoint.
     */
    public function uploadProfilePicture(Request $request)
    {
        $request->validate([
            'photo' => ['required','image','mimes:jpg,jpeg,png','max:5120'], // restrict to jpg/png, 5MB
        ]);

            // Retrieve a concrete Eloquent model instance for static analysis and safety
            $user = User::query()->findOrFail(Auth::id());

        // Additional MIME double-check (defense-in-depth)
        $tmp = $request->file('photo')->getRealPath();
        if (function_exists('finfo_open')) {
            $f = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $f ? finfo_file($f, $tmp) : null;
            if ($f) { finfo_close($f); }
            $allowed = ['image/jpeg','image/png'];
            if ($mime && !in_array($mime, $allowed, true)) {
                return response()->json(['success' => false, 'message' => 'Invalid image type.'], 422);
            }
        }

        // Basic dimension validation using getimagesize (avoid huge images / zip bombs)
        $tmpPath = $request->file('photo')->getPathname();
        $info = @getimagesize($tmpPath);
        if (!$info || !isset($info[0], $info[1])) {
            return response()->json(['success' => false, 'message' => 'Invalid image.'], 422);
        }
        [$width, $height] = [$info[0], $info[1]];
        if ($width > 4000 || $height > 4000) {
            return response()->json(['success' => false, 'message' => 'Image too large. Max 4000x4000.'], 422);
        }

        // Store on public disk under profile_pictures/
        $path = $request->file('photo')->store('profile_pictures', 'public');
        $user->profile_picture = $path; // accessor builds URL
        $user->save();

        return response()->json(['success' => true, 'path' => $path]);
    }

    /**
     * Finalize onboarding and redirect client to dashboard.
     */
    public function complete()
    {
        $userId = Auth::id();
        $user = $userId ? User::query()->find($userId) : null;
        if ($user) {
            $user->onboarding_completed = true;
            $user->save();
        }

        return response()->json(['success' => true, 'redirect' => route('dashboard')]);
    }
}
