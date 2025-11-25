<?php

namespace App\Http\Controllers;

use App\Models\ClubApplication;
use App\Models\ClubMembership;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClubApplicationAdminController extends Controller
{
    public function index(Request $request)
    {
        // Separate paginated lists for each status (with independent page names)
        $pending = ClubApplication::with(['club','user','processor'])
            ->activePending()
            ->orderByDesc('created_at')
            ->paginate(25, ['*'], 'pending_page');

        $approved = ClubApplication::with(['club','user','processor'])
            ->approved()
            ->orderByDesc('processed_at')
            ->paginate(15, ['*'], 'approved_page');

        $rejected = ClubApplication::with(['club','user','processor'])
            ->rejected()
            ->orderByDesc('processed_at')
            ->paginate(15, ['*'], 'rejected_page');

        $counts = [
            'pending' => ClubApplication::pending()->count(),
            'approved' => ClubApplication::approved()->count(),
            'rejected' => ClubApplication::rejected()->count(),
            'withdrawn' => ClubApplication::whereNotNull('withdrawn_at')->count(),
        ];

        return view('admin.clubs.applications', compact('pending','approved','rejected','counts'));
    }

    public function approve(ClubApplication $application)
    {
        if ($application->status !== 'pending' || $application->withdrawn_at) {
            return back()->withErrors(['app'=>'Already processed.']);
        }
        DB::transaction(function() use ($application) {
            $application->update([
                'status' => 'approved',
                'processed_by' => Auth::id(),
                'processed_at' => now(),
            ]);
            // Create membership if absent
            ClubMembership::firstOrCreate([
                'club_id' => $application->club_id,
                'user_id' => $application->user_id,
            ],[
                'role' => 'member',
                'status' => 'active'
            ]);
            Notification::create([
                'user_id' => $application->user_id,
                'type' => 'club.application.approved',
                'title' => 'Club Application Approved',
                'message' => 'Your application to join '.$application->club->name.' has been approved. Welcome aboard!',
                'data' => ['club_id'=>$application->club_id,'application_id'=>$application->id],
                'action_url' => route('clubs.show', $application->club->slug)
            ]);
        });
        return back()->with('success','Application approved and membership created.');
    }

    public function reject(ClubApplication $application, Request $request)
    {
        if ($application->status !== 'pending' || $application->withdrawn_at) {
            return back()->withErrors(['app'=>'Already processed.']);
        }
        DB::transaction(function() use ($application,$request) {
            $application->update([
                'status' => 'rejected',
                'processed_by' => Auth::id(),
                'processed_at' => now(),
            ]);
            Notification::create([
                'user_id' => $application->user_id,
                'type' => 'club.application.rejected',
                'title' => 'Club Application Update',
                'message' => 'Your application to join '.$application->club->name.' was not approved at this time.',
                'data' => ['club_id'=>$application->club_id,'application_id'=>$application->id],
                'action_url' => route('clubs.show', $application->club->slug)
            ]);
        });
        return back()->with('success','Application rejected.');
    }
}
