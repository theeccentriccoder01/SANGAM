<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ActivityService
{
    /**
     * Fetch recent activities performed by the given user.
     * Returns a collection of normalized items with keys:
     * - id (string), type, title, url, created_at (\Carbon\Carbon), icon (optional)
     * Visibility: if viewer cannot see private user, returns empty.
     */
    public function getRecentActivity(User $subject, int $limit = 10): Collection
    {
        // Basic visibility check: reuse simple rules like in profile show
        $viewer = Auth::user();
        if (!$this->canViewerSee($viewer, $subject)) {
            return collect();
        }

        $items = collect();

        // Posts created by the subject
        try {
            if (method_exists($subject, 'posts')) {
                $posts = $subject->posts()->select('id', 'title', 'content', 'created_at')
                    ->orderByDesc('created_at')->limit($limit)->get();
                foreach ($posts as $p) {
                    $title = $p->title ?: (string) str((string) $p->content)->limit(60);
                    $items->push([
                        'id' => 'post:'.$p->id,
                        'type' => 'post',
                        'title' => $title !== '' ? "Posted: $title" : 'Posted a new update',
                        'url' => route('social.dashboard').'#post-'.$p->id,
                        'icon' => 'post',
                        'created_at' => $p->created_at,
                    ]);
                }
            }
        } catch (\Throwable $e) {}

        // Comments created by the subject
        try {
            if (class_exists('App\\Models\\Comment')) {
                $comments = \App\Models\Comment::where('user_id', $subject->id)
                    ->select('id','post_id','content','created_at')
                    ->orderByDesc('created_at')->limit($limit)->get();
                foreach ($comments as $c) {
                    $items->push([
                        'id' => 'comment:'.$c->id,
                        'type' => 'comment',
                        'title' => 'Commented: '.(string) str((string) $c->content)->limit(60),
                        'url' => route('social.dashboard').'#post-'.$c->post_id,
                        'icon' => 'comment',
                        'created_at' => $c->created_at,
                    ]);
                }
            }
        } catch (\Throwable $e) {}

        // Likes by the subject
        try {
            if (class_exists('App\\Models\\Like')) {
                $likes = \App\Models\Like::where('user_id', $subject->id)
                    ->select('id','post_id','created_at')
                    ->orderByDesc('created_at')->limit($limit)->get();
                foreach ($likes as $l) {
                    $items->push([
                        'id' => 'like:'.$l->id,
                        'type' => 'like',
                        'title' => 'Liked a post',
                        'url' => route('social.dashboard').'#post-'.$l->post_id,
                        'icon' => 'like',
                        'created_at' => $l->created_at,
                    ]);
                }
            }
        } catch (\Throwable $e) {}

        // Follow actions by the subject (when subject is the follower)
        try {
            if (DB::getSchemaBuilder()->hasTable('follows')) {
                $follows = DB::table('follows')
                    ->where('follower_id', $subject->id)
                    ->orderByDesc('updated_at')
                    ->limit($limit)
                    ->get(['following_id','status','updated_at']);
                foreach ($follows as $f) {
                    $target = User::find($f->following_id);
                    $tName = $target?->name ?? 'someone';
                    $verb = ($f->status === 'accepted') ? 'Started following' : 'Requested to follow';
                    $items->push([
                        'id' => 'follow:'.$subject->id.'>'.$f->following_id.'@'.$f->updated_at,
                        'type' => 'follow',
                        'title' => $verb.' '.$tName,
                        'url' => $target ? route('users.show', $target->id) : '#',
                        'icon' => 'follow',
                        'created_at' => \Carbon\Carbon::parse($f->updated_at),
                    ]);
                }
            }
        } catch (\Throwable $e) {}

        // Events created/updated by the subject
        try {
            if (class_exists('App\\Models\\Event')) {
                $events = \App\Models\Event::where('created_by', $subject->id)
                    ->select('id','title','date','created_at','updated_at')
                    ->orderByDesc('updated_at')
                    ->limit($limit)
                    ->get();
                foreach ($events as $ev) {
                    $items->push([
                        'id' => 'event:'.$ev->id,
                        'type' => 'event',
                        'title' => 'Created event: '.($ev->title ?? 'Untitled'),
                        'url' => url('/events'),
                        'icon' => 'event',
                        'created_at' => $ev->created_at ?? $ev->updated_at,
                    ]);
                }
            }
        } catch (\Throwable $e) {}

        // Sort all by created_at desc and return top $limit
        return $items->sortByDesc('created_at')->take($limit)->values();
    }

    private function canViewerSee(?User $viewer, User $subject): bool
    {
        if ($viewer && $viewer->is_admin) return true;
        if ($viewer && $viewer->id === $subject->id) return true;
        // If subject has profile_visibility column and is private, require follow acceptance
        try {
            $visibility = $subject->profile_visibility ?? 'public';
            if ($visibility === 'public') return true;
            if (!$viewer) return false;
            // accepted follow?
            $accepted = DB::table('follows')
                ->where('follower_id', $viewer->id)
                ->where('following_id', $subject->id)
                ->where('status', 'accepted')
                ->exists();
            return $accepted;
        } catch (\Throwable $e) {
            // If column not present, default allow
            return true;
        }
    }
}
