<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubApplication;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ClubApplicationController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $club = Club::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $user = Auth::user();

        if ($user->banned) {
            if ($request->wantsJson()) {
                return response()->json(['error'=>'Account suspended'], 403);
            }
            return back()->withErrors(['apply' => 'Your account is suspended.']);
        }
        // Only students can apply to join clubs
        $userType = strtolower((string)($user->user_type ?? ''));
        if ($userType !== 'student') {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Only students can join clubs'], 403);
            }
            return back()->withErrors(['apply' => 'Only students can join clubs.']);
        }
        if ($club->isMember($user->id)) {
            if ($request->wantsJson()) {
                return response()->json(['message'=>'already-member'], 200);
            }
            return back()->with('success','You are already a member of this club.');
        }
        if ($club->hasPendingApplicationFor($user->id)) {
            if ($request->wantsJson()) {
                return response()->json(['message'=>'already-pending'], 200);
            }
            return back()->with('success','Your application is already pending review.');
        }

        $data = $request->validate([
            'motivation' => 'nullable|string|max:2000',
            'can_participate' => 'required|in:yes,no,maybe', // form field name retained
            'whatsapp_opt_in' => 'sometimes|boolean',
        ]);

        $application = ClubApplication::create([
            'club_id' => $club->id,
            'user_id' => $user->id,
            'name_snapshot' => $user->name,
            'motivation' => $data['motivation'] ?? null,
            'participation_choice' => $data['can_participate'] ?? null,
            'whatsapp_opt_in' => (bool)($data['whatsapp_opt_in'] ?? false),
            'status' => 'pending'
        ]);


        Log::info('Club application submitted', ['club_id'=>$club->id,'user_id'=>$user->id,'application_id'=>$application->id]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'submitted',
                'application_id' => $application->id,
            ], 201);
        }
        return back()->with('success','Application submitted. You will be notified after review.');
    }

    public function withdraw(Request $request, ClubApplication $application)
    {
        $user = Auth::user();
        if (!$user || $application->user_id !== $user->id) {
            if ($request->wantsJson()) {
                return response()->json(['error'=>'Not authorized'], 403);
            }
            return back()->withErrors(['withdraw'=>'Not authorized.']);
        }
        if ($application->status !== 'pending' || $application->withdrawn_at) {
            if ($request->wantsJson()) {
                return response()->json(['error'=>'Invalid state'], 422);
            }
            return back()->withErrors(['withdraw'=>'Cannot withdraw this application.']);
        }
        $application->update(['withdrawn_at' => now()]);
        // optional notification to admins (skipped - would need admin concept)
        if ($request->wantsJson()) {
            return response()->json(['message'=>'withdrawn']);
        }
        return back()->with('success','Application withdrawn. You can reapply if you change your mind.');
    }

    /**
     * Withdraw latest pending application by club slug for the authenticated user.
     * Enables immediate withdraw when application ID isn't yet known on the client.
     */
    public function withdrawBySlug(Request $request, string $slug)
    {
        $user = Auth::user();
        if (!$user) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Not authenticated'], 401);
            }
            return back()->withErrors(['withdraw' => 'Please login first.']);
        }

        $club = Club::where('slug', $slug)->where('is_active', true)->first();
        if (!$club) {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Club not found or inactive'], 404);
            }
            return back()->withErrors(['withdraw' => 'Club not found or inactive.']);
        }

        $application = ClubApplication::where('club_id', $club->id)
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->whereNull('withdrawn_at')
            ->latest('id')
            ->first();

        if (!$application) {
            if ($request->wantsJson()) {
                // Return 404 so frontend can optionally retry briefly (join->withdraw race)
                return response()->json(['error' => 'No pending application'], 404);
            }
            return back()->withErrors(['withdraw' => 'No pending application found.']);
        }

        $application->update(['withdrawn_at' => now()]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'withdrawn', 'application_id' => $application->id]);
        }
        return back()->with('success', 'Application withdrawn.');
    }
}
