<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ClubController extends Controller
{
    public function index()
    {
        // Render the static design but inject DB-driven clubs for the UI
        $pendingBySlug = collect();
        $joinedBySlug = collect();
        if (Auth::check()) {
            $pendingBySlug = \App\Models\ClubApplication::query()
                ->where('user_id', Auth::id())
                ->pending()
                ->with(['club:id,slug'])
                ->get()
                ->mapWithKeys(function($a){ return [$a->club->slug => $a->id]; });
            $joinedBySlug = \App\Models\ClubMembership::query()
                ->where('user_id', Auth::id())
                ->where('status', 'active')
                ->join('clubs','clubs.id','=','club_memberships.club_id')
                ->pluck('club_memberships.id','clubs.slug');
        }
        $clubs = Club::query()
            ->where('is_active', true)
            ->withCount(['activeMembers as members_count'])
            ->orderBy('name')
            ->get()
            ->map(function(Club $c) use ($pendingBySlug,$joinedBySlug){
                // Map to the structure expected by club.html
                return [
                    'key'     => $c->slug,
                    'type'    => ['art'], // optional simple tag; can be refined per category later
                    'emoji'   => '⭐',
                    'name'    => $c->name,
                    'faculty' => 'Faculty Coordinator: '.($c->faculty_name ?? optional($c->facultyAdvisor)->name ?? 'N/A'),
                    'img'     => $c->logo_image ?: $c->cover_image,
                    'images'  => (is_array($c->gallery_json) && count($c->gallery_json)) ? $c->gallery_json : array_values(array_filter([$c->cover_image, $c->logo_image])),
                    'desc'    => $c->short_description ?: ($c->description ? strip_tags($c->description) : ''),
                    'who'     => $c->description ? strip_tags($c->description) : ($c->short_description ?: ''),
                    'events'  => is_array($c->events_json) ? $c->events_json : [],
                    'members_count' => (int) ($c->members_count ?? 0),
                    'applicationId' => $pendingBySlug[$c->slug] ?? null,
                    'requested' => isset($pendingBySlug[$c->slug]),
                    'joined' => isset($joinedBySlug[$c->slug]),
                ];
            });
        $selected = $clubs->first()['key'] ?? null;
        return view('clubs.static', [
            'clubsJson' => $clubs->values()->toJson(JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),
            'selectedClubKey' => $selected,
        ]);
    }

    public function show(string $slug)
    {
        $pendingBySlug = collect();
        $joinedBySlug = collect();
        if (Auth::check()) {
            $pendingBySlug = \App\Models\ClubApplication::query()
                ->where('user_id', Auth::id())
                ->pending()
                ->with(['club:id,slug'])
                ->get()
                ->mapWithKeys(function($a){ return [$a->club->slug => $a->id]; });
            $joinedBySlug = \App\Models\ClubMembership::query()
                ->where('user_id', Auth::id())
                ->where('status', 'active')
                ->join('clubs','clubs.id','=','club_memberships.club_id')
                ->pluck('club_memberships.id','clubs.slug');
        }
        $clubs = Club::query()
            ->where('is_active', true)
            ->withCount(['activeMembers as members_count'])
            ->orderBy('name')
            ->get()
            ->map(function(Club $c) use ($pendingBySlug,$joinedBySlug){
                return [
                    'key'     => $c->slug,
                    'type'    => ['art'],
                    'emoji'   => '⭐',
                    'name'    => $c->name,
                    'faculty' => 'Faculty Coordinator: '.($c->faculty_name ?? optional($c->facultyAdvisor)->name ?? 'N/A'),
                    'img'     => $c->logo_image ?: $c->cover_image,
                    'images'  => (is_array($c->gallery_json) && count($c->gallery_json)) ? $c->gallery_json : array_values(array_filter([$c->cover_image, $c->logo_image])),
                    'desc'    => $c->short_description ?: ($c->description ? strip_tags($c->description) : ''),
                    'who'     => $c->description ? strip_tags($c->description) : ($c->short_description ?: ''),
                    'events'  => is_array($c->events_json) ? $c->events_json : [],
                    'members_count' => (int) ($c->members_count ?? 0),
                    'applicationId' => $pendingBySlug[$c->slug] ?? null,
                    'requested' => isset($pendingBySlug[$c->slug]),
                    'joined' => isset($joinedBySlug[$c->slug]),
                ];
            });
        $selected = $slug;
        return view('clubs.static', [
            'clubsJson' => $clubs->values()->toJson(JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),
            'selectedClubKey' => $selected,
        ]);
    }

    public function memberships()
    {
        $user = Auth::user();
        if(!$user){
            return redirect()->route('login');
        }
        $memberships = \App\Models\ClubMembership::where('user_id',$user->id)
            ->where('status','active')
            ->whereHas('club', function($q){ $q->where('is_active',true); })
            ->with('club')
            ->get();
        return view('clubs.memberships', compact('memberships'));
    }

    // Lightweight status endpoint to let UI reflect approvals in near real-time
    public function status(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'unauthorized'], 401);
        }
        $userId = Auth::id();
        $clubs = Club::query()->where('is_active', true)->get(['id','slug']);
        $bySlug = $clubs->keyBy('slug');

        $pending = \App\Models\ClubApplication::query()
            ->where('user_id', $userId)
            ->pending()
            ->pluck('id','club_id');

        $joined = \App\Models\ClubMembership::query()
            ->where('user_id', $userId)
            ->where('status','active')
            ->pluck('club_id');

        $payload = [];
        foreach ($clubs as $c) {
            $payload[$c->slug] = [
                'requested' => $pending->has($c->id),
                'applicationId' => $pending[$c->id] ?? null,
                'joined' => $joined->contains($c->id),
            ];
        }
        return response()->json(['statuses' => $payload]);
    }
}
