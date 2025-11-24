<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeopleSuggestionController extends Controller
{
    /**
     * Return a small list of suggested people the authenticated user may know.
     */
    public function suggestions(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['data' => []]);
        }

        // Pagination inputs (safe bounds)
        $perPage = (int) $request->query('per_page', 50);
        if ($perPage < 10) { $perPage = 10; }
        if ($perPage > 200) { $perPage = 200; }
        $page = max(1, (int) $request->query('page', 1));

        // Base query: all non-banned users except self.
        $base = User::query()
            ->where('id', '!=', $user->id)
            ->where('banned', false);

        // Total users for pagination (count on base to avoid addSelect side-effects)
        $total = (clone $base)->count('id');

        // Compute mutual connections count: common followings between the current user
        // and the suggested user (both sides must be accepted).
        $uid = (int) $user->id;
        $ranked = (clone $base)
            ->addSelect(['id','name','profile_picture','user_type','department'])
            ->addSelect(['mutual_count' => DB::table('follows as f1')
                ->selectRaw('COUNT(*)')
                ->whereColumn('f1.follower_id', 'users.id')
                ->where('f1.status', 'accepted')
                ->whereExists(function ($q) use ($uid) {
                    $q->from('follows as f2')
                      ->where('f2.follower_id', $uid)
                      ->whereColumn('f2.following_id', 'f1.following_id')
                      ->where('f2.status', 'accepted');
                })
            ])
            ->orderByDesc('mutual_count')
            ->orderBy('name')
            ->forPage($page, $perPage)
            ->get();

        $users = $ranked->map(function ($u) {
            // Build a compact payload with optional fields
            return [
                'id' => $u->id,
                'name' => $u->name,
                'photo' => $u->profile_picture_url ?? null,
                'user_type' => $u->user_type ?? null,
                'department' => $u->department ?? null,
                'mutual_count' => (int) ($u->mutual_count ?? 0),
            ];
        });

        $hasMore = ($page * $perPage) < $total;

        return response()->json([
            'data' => $users,
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'has_more' => $hasMore,
            ],
        ]);
    }
}
