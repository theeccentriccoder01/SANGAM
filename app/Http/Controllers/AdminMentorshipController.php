<?php

namespace App\Http\Controllers;

use App\Models\MentorshipProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AdminMentorshipController extends Controller
{
    public function index()
    {
        // list pending programs
        $pending = MentorshipProgram::where('status','pending')
            ->with('mentor:id,name')
            ->orderByDesc('created_at')
            ->paginate(20);

        // history of approved programs (most recent first)
        $approved = MentorshipProgram::where('status','approved')
            ->with('mentor:id,name')
            ->orderByDesc('approved_at')
            ->paginate(10, ['*'], 'approved_page');

        return view('admin.mentorship.index', compact('pending','approved'));
    }

    public function approve(MentorshipProgram $program)
    {
        $program->status = 'approved';
        $program->approved_at = now();
        $program->approved_by = Auth::id();
        $program->save();
        // bump mentorship cache version to reflect new availability
        $this->bumpCacheVersion();
        return back()->with('success', 'Program approved.');
    }

    public function reject(MentorshipProgram $program)
    {
        $program->status = 'rejected';
        $program->approved_at = null;
        $program->approved_by = null;
        $program->save();
        $this->bumpCacheVersion();
        return back()->with('success', 'Program rejected.');
    }

    public function close(MentorshipProgram $program)
    {
        // Admin can force-close any program
        $program->is_closed = true;
        $program->closed_at = now();
        $program->save();
        $this->bumpCacheVersion();
        return back()->with('success', 'Program stopped/closed.');
    }

    public function destroy(MentorshipProgram $program)
    {
        $program->delete();
        $this->bumpCacheVersion();
        return back()->with('success', 'Program deleted.');
    }

    private function bumpCacheVersion(): void
    {
        if (!Cache::has('mentorship:ver')) {
            Cache::forever('mentorship:ver', 1);
        } else {
            $new = Cache::increment('mentorship:ver');
            if (!$new) {
                $current = (int) (Cache::get('mentorship:ver') ?? 1);
                Cache::forever('mentorship:ver', $current + 1);
            }
        }
    }
}
