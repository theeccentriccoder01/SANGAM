<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_visibility',
        'show_email',
        'show_phone',
        'show_birthday',
        'allow_friend_requests',
        'require_approval_for_posts',
        'email_notifications',
        'push_notifications',
        'notify_on_follow',
        'notify_on_like',
        'notify_on_comment',
        'notify_on_mention',
        'notify_on_message',
        'feed_algorithm',
        'show_sensitive_content',
        'blocked_users',
        'muted_keywords',
    ];

    protected $casts = [
        'show_email' => 'boolean',
        'show_phone' => 'boolean',
        'show_birthday' => 'boolean',
        'allow_friend_requests' => 'boolean',
        'require_approval_for_posts' => 'boolean',
        'email_notifications' => 'boolean',
        'push_notifications' => 'boolean',
        'notify_on_follow' => 'boolean',
        'notify_on_like' => 'boolean',
        'notify_on_comment' => 'boolean',
        'notify_on_mention' => 'boolean',
        'notify_on_message' => 'boolean',
        'show_sensitive_content' => 'boolean',
        'blocked_users' => 'array',
        'muted_keywords' => 'array',
    ];

    /**
     * User relationship
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
