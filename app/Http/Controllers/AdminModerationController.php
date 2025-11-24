<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminModerationController extends Controller
{
    public function hidePost(Post $post, Request $request)
    {
        $request->validate(['reason' => ['nullable','string','max:255']]);
        $post->is_hidden = true;
        $post->moderation_status = 'removed';
        $post->flagged_reason = $request->input('reason');
        $post->hidden_at = now();
        $post->moderated_by = Auth::id();
        $post->moderated_at = now();
        $post->save();

        return back()->with('success', 'Post hidden for all users.');
    }

    public function unhidePost(Post $post)
    {
        $post->is_hidden = false;
        $post->moderation_status = 'clean';
        $post->hidden_at = null;
        $post->flagged_reason = null;
        $post->moderated_by = Auth::id();
        $post->moderated_at = now();
        $post->save();

        return back()->with('success', 'Post restored and visible.');
    }

    public function flagPost(Post $post, Request $request)
    {
        $request->validate(['reason' => ['nullable','string','max:255']]);
        $post->moderation_status = 'flagged';
        $post->flagged_reason = $request->input('reason');
        $post->moderated_by = Auth::id();
        $post->moderated_at = now();
        $post->save();

        return back()->with('success', 'Post flagged as inappropriate.');
    }

    public function unflagPost(Post $post)
    {
        // Do not change hidden state, only clear the flag
        $post->moderation_status = 'clean';
        $post->flagged_reason = null;
        $post->moderated_by = Auth::id();
        $post->moderated_at = now();
        $post->save();

        return back()->with('success', 'Post flag removed.');
    }

    public function hideComment(Comment $comment, Request $request)
    {
        $request->validate(['reason' => ['nullable','string','max:255']]);
        $comment->is_hidden = true;
        $comment->flagged_reason = $request->input('reason');
        $comment->moderated_by = Auth::id();
        $comment->moderated_at = now();
        $comment->save();

        return back()->with('success', 'Comment hidden for all users.');
    }

    public function unhideComment(Comment $comment)
    {
        $comment->is_hidden = false;
        $comment->flagged_reason = null;
        $comment->moderated_by = Auth::id();
        $comment->moderated_at = now();
        $comment->save();

        return back()->with('success', 'Comment restored and visible.');
    }
}
