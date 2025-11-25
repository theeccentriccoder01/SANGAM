<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ClubApiController extends Controller
{
    /**
     * Return active member counts per club slug.
     * Counts are computed from club_memberships (status = 'active').
     * Response shape: { counts: { [slug]: number }, updatedAt: ISO8601 }
     */
    public function memberCounts(): JsonResponse
    {
        // Join memberships with clubs to get stable slugs
        $rows = DB::table('club_memberships')
            ->join('clubs', 'clubs.id', '=', 'club_memberships.club_id')
            ->where('club_memberships.status', 'active')
            ->groupBy('clubs.slug')
            ->selectRaw('clubs.slug as slug, COUNT(*) as cnt')
            ->pluck('cnt', 'slug');

        // Cast to simple array for JSON
        $counts = [];
        foreach ($rows as $slug => $cnt) {
            $counts[$slug] = (int) $cnt;
        }

        return response()->json([
            'counts' => $counts,
            'updatedAt' => now()->toIso8601String(),
        ]);
    }
}
