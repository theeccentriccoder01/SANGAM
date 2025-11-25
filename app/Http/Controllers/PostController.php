<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use App\Models\PostShare;
use App\Models\User;
use App\Http\Requests\StorePostRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Notification;

class PostController extends Controller
{
    /**
     * Display posts for the feed
     */
    public function index(Request $request)
    {
        $posts = Post::with([
                'user',
                'likes',
                'comments' => function ($q) {
                    $q->notHidden()->with('user');
                }
            ])
            ->notHidden()
            ->visibleTo(Auth::user())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Add additional data for frontend
        $posts->getCollection()->transform(function ($post) {
            return [
                'id' => $post->id,
                'user' => [
                    'id' => $post->user->id,
                    'name' => $post->user->name,
                    'headline' => $post->user->headline ?? $post->user->user_type,
                    // Use accessor to avoid bad paths and keep consistent with Blade
                    'profile_picture_url' => $post->user->profile_picture_url,
                    // Keep legacy key for any callers still using `avatar`
                    'avatar' => $post->user->profile_picture_url ?? asset('images/avatar5.png'),
                ],
                'title' => $post->title,
                'content' => $post->content,
                'image' => $post->media_url,
                'timestamp' => $post->time_ago,
                'likes' => $post->likes_count,
                'comments' => $post->comments_count,
                'shares' => $post->shares_count,
                'is_liked' => $post->isLikedBy(Auth::user()),
                'created_at' => $post->created_at
            ];
        });

        if ($request->expectsJson()) {
            return response()->json($posts);
        }

        return $posts;
    }

    /**
     * Store a new post
     */
    public function store(StorePostRequest $request)
    {
        // Handle text + optional image upload
        Log::info('Post store request:', [
            'has_media' => $request->hasFile('media'),
            'content_input' => $request->input('content'),
            'method' => $request->method(),
        ]);

    // Get content directly from request input
        $content = $request->input('content', '');
    $title = (string) $request->input('title', '');

        // Defensive: If the content accidentally contains a URL-encoded query string
        // like "_token=...&content=Hi", extract the actual content value.
        if (is_string($content) && $content !== '' && (strpos($content, '=') !== false && strpos($content, '&') !== false)) {
            $parsed = [];
            parse_str($content, $parsed);
            if (isset($parsed['content']) && is_string($parsed['content'])) {
                $content = (string) $parsed['content'];
            }
        }

    // Defensive: If content is a JSON string (from older attempts), decode and extract the actual text
        $maybeJson = trim((string) $content);
        if (is_string($maybeJson) && $maybeJson !== '' && str_starts_with($maybeJson, '{') && str_contains($maybeJson, '"content"')) {
            $decoded = json_decode($maybeJson, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && array_key_exists('content', $decoded)) {
                $content = (string) $decoded['content'];
            }
        }

    // Sanitize similar to StorePostRequest but preserve safe formatting
    $content = (string) $content;
    $content = preg_replace('/<\s*script[^>]*>.*?<\s*\/\s*script\s*>/is', '', $content);
    $content = preg_replace('/<\s*style[^>]*>.*?<\s*\/\s*style\s*>/is', '', $content);
    $allowed = '<b><strong><i><em><u><s><ul><ol><li><p><br><blockquote><code><pre>';
    $content = strip_tags($content, $allowed);
    $content = trim($content);

    Log::info('Content extracted (sanitized):', [
            'content' => $content,
            'content_length' => strlen($content),
        ]);

        // Use the validated data but ensure content is properly set
    $validated = $request->validated();
    $validated['content'] = $content;

        // Run local moderation checks (free, fast)
        try {
            $moderator = app(\App\Services\ContentModerationService::class);
            // Analyze both title and content to catch issues in either field
            $textToCheck = trim(((string) ($validated['title'] ?? '')) . ' ' . ((string) ($validated['content'] ?? '')));
            $textRes = $moderator->analyzeText($textToCheck);
            $imageRes = null;
            if ($request->hasFile('media')) {
                $imageRes = $moderator->analyzeImage($request->file('media'));
            }

            $decision = $textRes['decision'] ?? \App\Services\ContentModerationService::APPROVED;
            $reasons = $textRes['reasons'] ?? [];
            $scores = $textRes['scores'] ?? [];
            if ($imageRes) {
                // Merge image decision conservatively: any REJECTED rejects; NEEDS_REVIEW upgrades review
                $d2 = $imageRes['decision'] ?? \App\Services\ContentModerationService::APPROVED;
                $reasons = array_values(array_unique(array_merge($reasons, (array) ($imageRes['reasons'] ?? []))));
                $scores = array_merge($scores, (array) ($imageRes['scores'] ?? []));
                if ($d2 === \App\Services\ContentModerationService::REJECTED) {
                    $decision = $d2;
                } elseif ($d2 === \App\Services\ContentModerationService::NEEDS_REVIEW && $decision === \App\Services\ContentModerationService::APPROVED) {
                    $decision = $d2;
                }
            }

            if ($decision === \App\Services\ContentModerationService::REJECTED) {
                // Log a concise moderation reject for audit (mask content length only)
                try {
                    \Log::warning('Post rejected by moderation', [
                        'user_id' => Auth::id(),
                        'title_len' => strlen((string) ($validated['title'] ?? '')),
                        'content_len' => strlen((string) ($validated['content'] ?? '')),
                        'reasons' => $reasons,
                        'scores' => $scores,
                    ]);
                } catch (\Throwable $e) { /* ignore log failures */ }
                return response()->json([
                    'success' => false,
                    'message' => 'This post appears to violate our community guidelines and cannot be published.',
                    'moderation' => [ 'decision' => $decision, 'reasons' => $reasons ],
                ], 422);
            }
        } catch (\Throwable $e) {
            // On moderation exception, proceed with a safe fallback per config
            $fallback = config('moderation.fallback_decision', 'needs_review');
            if ($fallback === 'reject') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to process your post at this time. Please try again shortly.',
                ], 503);
            }
            // else continue; will mark as needs_review below
        }

        DB::beginTransaction();
        try {
            // Use mass assignment protection
            $postData = [
                'user_id' => Auth::id(),
                'title' => $validated['title'] ?? null,
                'content' => $validated['content'] ?? null,
                'visibility' => $validated['visibility'] ?? 'public',
            ];

            // If an image is uploaded, store it and set media fields
            if ($request->hasFile('media')) {
                $path = $request->file('media')->store('posts', 'public');
                $postData['media_url'] = $path; // accessor will build full URL
                $postData['media_type'] = 'image';
                $postData['post_type'] = 'image';
            } else {
                $postData['post_type'] = 'text';
            }

            $post = Post::create($postData);
            $post->save();

            // Apply moderation status after creation
            try {
                if (!isset($decision)) {
                    $decision = \App\Services\ContentModerationService::APPROVED;
                }
                if ($decision === \App\Services\ContentModerationService::APPROVED) {
                    // visible
                    $post->is_hidden = false;
                    // keep enum values: clean|flagged|removed
                    $post->moderation_status = 'clean';
                } elseif ($decision === \App\Services\ContentModerationService::NEEDS_REVIEW) {
                    $post->is_hidden = true;
                    // use 'flagged' to represent under review in DB enum
                    $post->moderation_status = 'flagged';
                    $post->flagged_reason = json_encode(['auto' => true, 'reasons' => $reasons ?? [], 'scores' => $scores ?? []]);
                }
                $post->save();
            } catch (\Throwable $e) {
                // If we can't set status, keep default visible to avoid breaking post flow
            }

            // Update user posts count safely
            /** @var User $user */
            $user = Auth::user();
            $user->posts_count = ($user->posts_count ?? 0) + 1;
            $user->save();

            DB::commit();

            // Notify accepted followers about the new post
            try {
                $followerIds = \App\Models\Follow::where('following_id', $user->id)
                    ->where('status', 'accepted')
                    ->pluck('follower_id');
                if ($followerIds->count() > 0) {
                    $notifications = [];
                    $now = now();
                    $title = $user->name . ' posted an update';
                    $message = str($content)->limit(80);
                    $actionUrl = route('dashboard') . '#post-' . $post->id;
                    foreach ($followerIds as $fid) {
                        $notifications[] = [
                            'user_id' => $fid,
                            'type' => 'post.created',
                            'title' => $title,
                            'message' => (string) $message,
                            'action_url' => $actionUrl,
                            'data' => json_encode(['post_id' => $post->id, 'author_id' => $user->id]),
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                    if (!empty($notifications)) {
                        \App\Models\Notification::insert($notifications);
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Failed to create follower notifications: ' . $e->getMessage());
            }

            // IMPORTANT: Fetch the post fresh from database to ensure we have the actual saved content
            $freshPost = Post::with('user')->find($post->id);

            Log::info('Fresh post from database:', [
                'fresh_content' => $freshPost->content,
                'fresh_content_length' => strlen($freshPost->content ?? ''),
                'original_content' => $post->content,
            ]);

            // If normal web request, redirect back to dashboard
            if (!$request->expectsJson()) {
                $msg = ($post->is_hidden === true)
                    ? 'Your post is under review and will be published after it passes moderation.'
                    : 'Post created';
                return redirect()->route('dashboard')->with('success', $msg);
            }

        // JSON response for AJAX callers
            return response()->json([
                'success' => true,
                'message' => ($post->is_hidden === true)
                    ? 'Your post is under review and will be published after it passes moderation.'
                    : 'Post created successfully!',
                'post' => [
                    'id' => $freshPost->id,
                    'user' => [
                        'id' => $freshPost->user->id,
                        'name' => $freshPost->user->name,
                        'headline' => $freshPost->user->user_type ?? 'Member',
                        // Provide both keys; prefer accessor for correctness
                        'profile_picture_url' => $freshPost->user->profile_picture_url,
                        'avatar' => $freshPost->user->profile_picture_url ?? asset('images/avatar5.png'),
                    ],
                    'title' => $freshPost->title,
                    'content' => $freshPost->content,
            'image' => $freshPost->media_url,
            'media_type' => $freshPost->media_type,
                    'timestamp' => 'now',
                    'likes' => 0,
                    'comments' => 0,
                    'shares' => 0,
                    'is_liked' => false,
                    // Expose a client-friendly status while keeping DB enum internally
                    'moderation_status' => $post->is_hidden ? 'needs_review' : 'approved'
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $ve->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Post create failed: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create post. Please try again.'
            ], 500);
        }
    }

    /**
     * Toggle like on a post
     */
    public function toggleLike(Post $post)
    {
        try {
            $user = Auth::user();
            $existingLike = $post->likes()->where('user_id', $user->id)->first();

            if ($existingLike) {
                // Unlike the post
                $existingLike->delete();
                $post->decrementLikes();
                $isLiked = false;
            } else {
                // Like the post
                $post->likes()->create(['user_id' => $user->id]);
                $post->incrementLikes();
                $isLiked = true;

                // Notify post author about the like (avoid self-notification)
                try {
                    if ($post->user_id !== $user->id) {
                        Notification::create([
                            'user_id' => $post->user_id,
                            'type' => 'post.liked',
                            'title' => $user->name . ' liked your post',
                            'message' => str((string) $post->title ?: (string) $post->content)->limit(60),
                            'data' => ['post_id' => $post->id, 'liked_by' => $user->id],
                            'action_url' => route('dashboard') . '#post-' . $post->id,
                        ]);
                    }
                } catch (\Throwable $e) {
                    // ignore
                }
            }

            return response()->json([
                'success' => true,
                'is_liked' => $isLiked,
                'likes_count' => $post->fresh()->likes_count
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle like'
            ], 500);
        }
    }

    /**
     * Add a comment to a post
     */
    public function addComment(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|max:500',
            'parent_id' => 'nullable|exists:comments,id'
        ]);

        try {
            $comment = $post->comments()->create([
                'user_id' => Auth::id(),
                'content' => $validated['content'],
                'parent_id' => $validated['parent_id'] ?? null
            ]);

            $post->incrementComments();
            $comment->load('user');

            // Notify post author about the new comment (avoid self-notification)
            try {
                $actor = Auth::user();
                if ($post->user_id !== $actor->id) {
                    Notification::create([
                        'user_id' => $post->user_id,
                        'type' => 'comment.added',
                        'title' => $actor->name . ' commented on your post',
                        'message' => str($validated['content'])->limit(100),
                        'data' => ['post_id' => $post->id, 'comment_id' => $comment->id, 'by' => $actor->id],
                        'action_url' => route('dashboard') . '#post-' . $post->id,
                    ]);
                }
            } catch (\Throwable $e) {
                // ignore
            }

            return response()->json([
                'success' => true,
                'comment' => [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'user' => [
                        'id' => $comment->user->id,
                        'name' => $comment->user->name,
                        'avatar' => $comment->user->profile_picture
                            ? asset('storage/' . $comment->user->profile_picture)
                            : asset('images/avatar5.png')
                    ],
                    'time_ago' => $comment->time_ago,
                    'likes_count' => 0,
                    'is_liked' => false
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add comment'
            ], 500);
        }
    }

    /**
     * Share a post
     */
    public function sharePost(Request $request, Post $post)
    {
        $request->validate([
            'comment' => 'nullable|max:500'
        ]);

        try {
            PostShare::create([
                'user_id' => Auth::id(),
                'post_id' => $post->id,
                'comment' => $request->comment
            ]);

            $post->incrementShares();

            return response()->json([
                'success' => true,
                'message' => 'Post shared successfully!',
                'shares_count' => $post->fresh()->shares_count
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to share post'
            ], 500);
        }
    }

    /**
     * Delete a post
     */
    public function destroy(Post $post)
    {
        // Check if user owns the post
        if ($post->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        try {
            DB::beginTransaction();
            // Delete media file if exists (use raw DB value, not accessor URL)
            $rawMediaPath = $post->getRawOriginal('media_url');
            if ($rawMediaPath) {
                Storage::disk('public')->delete($rawMediaPath);
            }

            // Delete likes on this post (polymorphic likes)
            Like::where('likeable_type', Post::class)
                ->where('likeable_id', $post->id)
                ->delete();

            // Delete shares for this post
            PostShare::where('post_id', $post->id)->delete();

            // Delete comments for this post, and likes on those comments
            $commentIds = Comment::where('post_id', $post->id)->pluck('id');
            if ($commentIds->count() > 0) {
                Like::where('likeable_type', Comment::class)
                    ->whereIn('likeable_id', $commentIds->all())
                    ->delete();
                Comment::whereIn('id', $commentIds->all())->delete();
            }

            // Finally delete the post
            $post->delete();

            // Update user posts count safely
            /** @var User $user */
            $user = Auth::user();
            $user->posts_count = max(0, ($user->posts_count ?? 0) - 1);
            $user->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Post deleted successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete post'
            ], 500);
        }
    }

    /**
     * Get comments for a post
     */
    public function getComments(Post $post)
    {
        $comments = $post->comments()
            ->notHidden()
            ->with([
                'user',
                'replies' => function ($q) {
                    $q->notHidden()->with('user');
                }
            ])
            ->whereNull('parent_id') // Only get parent comments
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $comments->getCollection()->transform(function ($comment) {
            return [
                'id' => $comment->id,
                'content' => $comment->content,
                'user' => [
                    'id' => $comment->user->id,
                    'name' => $comment->user->name,
                    'avatar' => $comment->user->profile_picture
                        ? asset('storage/' . $comment->user->profile_picture)
                        : asset('images/default-avatar.png')
                ],
                'time_ago' => $comment->time_ago,
                'likes_count' => $comment->likes_count,
                'is_liked' => $comment->isLikedBy(Auth::user()),
                'replies' => $comment->replies->map(function ($reply) {
                    return [
                        'id' => $reply->id,
                        'content' => $reply->content,
                        'user' => [
                            'id' => $reply->user->id,
                            'name' => $reply->user->name,
                            'avatar' => $reply->user->profile_picture
                                ? asset('storage/' . $reply->user->profile_picture)
                                : asset('images/avatar5.png')
                        ],
                        'time_ago' => $reply->time_ago,
                        'likes_count' => $reply->likes_count,
                        'is_liked' => $reply->isLikedBy(Auth::user())
                    ];
                })
            ];
        });

        return response()->json($comments);
    }
}
