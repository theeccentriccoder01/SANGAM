<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ChatController extends Controller
{
    /**
     * Return a list of contacts (users the authenticated user follows).
     * Each contact includes id, name, photo and last_message (if any) and unread_count.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['data' => []]);
        }

        // Only include contacts where follow is accepted in both directions. This
        // prevents users that the current user followed (but who didn't follow
        // back) from appearing in the Chats list.
        $followingIds = Follow::where('follower_id', $user->id)
            ->where('status', 'accepted')
            ->pluck('following_id')
            ->toArray();

        // Filter to those who also follow the current user with status 'accepted'
        $mutualIds = \App\Models\Follow::whereIn('follower_id', $followingIds)
            ->where('following_id', $user->id)
            ->where('status', 'accepted')
            ->pluck('follower_id')
            ->toArray();

        $contacts = User::whereIn('id', $mutualIds)
            ->where('banned', false)
            ->get(['id', 'name', 'profile_picture'])
            ->map(function ($u) use ($user) {
                $last = Message::conversation($user->id, $u->id)->latest('created_at')->first();
                $unread = Message::where('sender_id', $u->id)
                    ->where('receiver_id', $user->id)
                    ->where('is_read', false)
                    ->count();

                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'photo' => $u->profile_picture_url ?? null,
                    'last_message' => $last ? $last->message : null,
                    'last_time' => $last ? $last->created_at->toIso8601String() : null,
                    'unread_count' => $unread,
                ];
            });

        return response()->json(['data' => $contacts]);
    }

    /**
     * Return the conversation messages between the authenticated user and another user.
     */
    public function messages(Request $request, $otherId)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['data' => []]);
        }

        $other = User::find($otherId);
        if (! $other) {
            return response()->json(['data' => []], 404);
        }

        // Only allow viewing messages for mutually connected users and non-banned targets
        $a = Follow::where('follower_id', $user->id)->where('following_id', $other->id)->where('status', 'accepted')->exists();
        $b = Follow::where('follower_id', $other->id)->where('following_id', $user->id)->where('status', 'accepted')->exists();
        if (! ($a && $b) || ($other->banned ?? false)) {
            return response()->json(['message' => 'You are not connected to this user'], 403);
        }
        // Cursor pagination: fetch the most recent N messages, optionally before a timestamp
        $limit = (int) $request->query('limit', 50);
        $limit = max(1, min(100, $limit));
        $before = $request->query('before'); // ISO8601 string or date

        $query = Message::conversation($user->id, $other->id);
        if ($before) {
            try {
                $beforeTs = Carbon::parse($before);
                $query->where('created_at', '<', $beforeTs);
            } catch (\Throwable $e) {
                // ignore invalid cursor
            }
        }

        // Fetch one extra to determine if there are more
        $payload = $query->orderBy('created_at', 'desc')->limit($limit + 1)->get();
        $hasMore = $payload->count() > $limit;
        $slice = $hasMore ? $payload->slice(0, $limit) : $payload;
        // Reverse to chronological order for UI
        $messages = $slice->reverse()->values()->map(function ($m) use ($user) {
            return [
                'id' => $m->id,
                'sender_id' => $m->sender_id,
                'receiver_id' => $m->receiver_id,
                'text' => $m->message,
                'time' => $m->created_at->toIso8601String(),
                'is_read' => (bool) $m->is_read,
            ];
        });

        // mark unread messages addressed to current user as read
        Message::where('sender_id', $other->id)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $nextBefore = null;
        if ($messages->count() > 0) {
            // next cursor should be the created_at of the first (oldest) element in the returned window
            $first = $messages->first();
            $nextBefore = $first['time'] ?? null;
        }

        return response()->json([
            'data' => $messages,
            'meta' => [
                'has_more' => $hasMore,
                'next_before' => $hasMore ? $nextBefore : null,
                'limit' => $limit,
            ],
        ]);
    }

    /**
     * Store a new message from authenticated user to other user.
     * Only allowed if both users follow each other (mutual follow).
     */
    public function store(Request $request, $otherId)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $other = User::find($otherId);
        if (! $other) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // require mutual follow
        $a = Follow::where('follower_id', $user->id)->where('following_id', $other->id)->where('status', 'accepted')->exists();
        $b = Follow::where('follower_id', $other->id)->where('following_id', $user->id)->where('status', 'accepted')->exists();
        if (! ($a && $b) || ($other->banned ?? false)) {
            return response()->json(['message' => 'You are not connected to this user'], 403);
        }

        $validated = $request->validate(['message' => 'required|string|max:5000']);

        $msg = Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $other->id,
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        return response()->json(['data' => [
            'id' => $msg->id,
            'sender_id' => $msg->sender_id,
            'receiver_id' => $msg->receiver_id,
            'text' => $msg->message,
            'time' => $msg->created_at->toIso8601String(),
        ]], 201);
    }

    /**
     * Mark all unread messages from the other user as read for the authenticated user.
     * Returns a list of updated message IDs (best-effort for UI syncing).
     */
    public function markRead(Request $request, $otherId)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $other = User::find($otherId);
        if (! $other) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // require mutual follow and ensure other is not banned
        $a = Follow::where('follower_id', $user->id)->where('following_id', $other->id)->where('status', 'accepted')->exists();
        $b = Follow::where('follower_id', $other->id)->where('following_id', $user->id)->where('status', 'accepted')->exists();
        if (! ($a && $b) || ($other->banned ?? false)) {
            return response()->json(['message' => 'You are not connected to this user'], 403);
        }

        // get ids of unread messages to update
        $ids = Message::where('sender_id', $other->id)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->pluck('id')
            ->all();

        if (! empty($ids)) {
            Message::whereIn('id', $ids)->update(['is_read' => true]);
        }

        return response()->json([
            'updated' => array_map(function ($id) {
                return ['id' => $id, 'is_read' => true];
            }, $ids),
        ]);
    }
}
