<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class StoryController extends Controller
{
    /**
     * Store a newly created story.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        // Validate media upload and optional caption
        $validated = $request->validate([
            'media'   => 'required|file|mimes:jpeg,jpg,png,webp,mp4,webm|max:51200', // max 50MB
            'caption' => 'nullable|string|max:1000',
        ]);

    $file = $validated['media'];
        $mime = $file->getMimeType() ?: '';
        $mediaType = str_starts_with($mime, 'video/') ? 'video' : 'image';

        // Store file in public disk under stories
    $path = $file->store('stories', 'public');
        if (! $path) {
            return response()->json(['success' => false, 'message' => 'Upload failed'], 422);
        }

        $publicUrl = asset('storage/' . ltrim($path, '/'));

        $story = Story::create([
            'user_id'    => $user->id,
            'media_url'  => $publicUrl,
            'media_type' => $mediaType,
            'caption'    => $validated['caption'] ?? null,
            'expires_at' => now()->addHours(24),
            'views_count'=> 0,
        ]);

        $story->load(['user:id,name,profile_picture']);

        // Shape response
        return response()->json([
            'success' => true,
            'story' => [
                'id' => $story->id,
                'media_url' => $story->media_url,
                'media_type' => $story->media_type,
                'caption' => $story->caption,
                'expires_at' => $story->expires_at,
                'user' => [
                    'id' => $story->user->id,
                    'name' => $story->user->name,
                    'profile_picture_url' => $story->user->profile_picture_url,
                ],
            ],
        ]);
    }

    /**
     * Mark a story as viewed by the current user.
     */
    public function markViewed(Story $story, Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        if ($story->isExpired()) {
            return response()->json(['success' => false, 'message' => 'Story expired'], 410);
        }

        $story->markAsViewedBy($user);

        return response()->json(['success' => true, 'views_count' => $story->views_count]);
    }
}
