<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Class Post
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $title
 * @property string|null $content
 * @property string|null $media_url
 * @property string|null $media_type
 * @property string|null $post_type
 * @property int $likes_count
 * @property int $comments_count
 * @property int $shares_count
 * @property bool|null $is_pinned
 * @property string $visibility
 * @property bool|null $is_hidden
 * @property string|null $moderation_status
 * @property string|null $flagged_reason
 * @property \Illuminate\Support\Carbon|null $hidden_at
 * @property int|null $moderated_by
 * @property \Illuminate\Support\Carbon|null $moderated_at
 * @property-read string|null $media_url
 * @property-read string $time_ago
 *
 * @property-read \App\Models\User $user
 */
class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
    'title',
        'content',
        'media_url',
        'media_type',
        'post_type',
        'likes_count',
        'comments_count',
        'shares_count',
        'is_pinned',
        'visibility',
    ];

    // Prevent mass assignment of moderation fields (updated only by admins/controllers explicitly)
    protected $guarded = [
        'is_hidden',
        'moderation_status',
        'flagged_reason',
        'hidden_at',
        'moderated_by',
        'moderated_at',
    ];
    protected $casts = [
        'is_pinned' => 'boolean',
        'likes_count' => 'integer',
        'comments_count' => 'integer',
        'shares_count' => 'integer',
        'is_hidden' => 'boolean',
        'hidden_at' => 'datetime',
        'moderated_at' => 'datetime',
    ];

    /**
     * Get the user who created the post
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all comments for the post
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get all likes for the post
     */
    public function likes(): MorphMany
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    /**
     * Get all shares for the post
     */
    public function shares(): HasMany
    {
        return $this->hasMany(PostShare::class);
    }

    /**
     * Check if the post is liked by a specific user
     */
    public function isLikedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->likes()->where('user_id', $user->id)->exists();
    }

    /**
     * Get the media URL with full path
     */
    public function getMediaUrlAttribute($value)
    {
        if ($value && ! str_starts_with($value, 'http')) {
            // Always return a domain-relative URL so it works regardless of APP_URL
            $value = ltrim($value, '/');
            if (! str_starts_with($value, 'storage/')) {
                return '/storage/' . $value;
            }
            // If it already begins with storage/, ensure a single leading slash
            return '/' . $value;
        }

        return $value;
    }

    /**
     * Accessor to normalize content: if stored as a JSON string with a "content" key,
     * decode and return just the text. This also fixes older rows created before the fix.
     */
    public function getContentAttribute($value)
    {
        if (is_string($value)) {
            $trimmed = trim($value);
            if ($trimmed !== '' && str_starts_with($trimmed, '{') && str_contains($trimmed, '"content"')) {
                $decoded = json_decode($trimmed, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && array_key_exists('content', $decoded)) {
                    $value = (string) $decoded['content'];
                }
            }
            // Also handle mistakenly stored URL-encoded query strings like "_token=...&content=Hi there"
            if (is_string($value) && strpos($value, 'content=') !== false && strpos($value, '=') !== false && strpos($value, '&') !== false) {
                $parsed = [];
                parse_str($value, $parsed);
                if (isset($parsed['content']) && is_string($parsed['content'])) {
                    $value = (string) $parsed['content'];
                }
            }
        }

    // Final sanitize: remove scripts/styles but keep safe formatting tags
    $value = (string) $value;
    $value = preg_replace('/<\s*script[^>]*>.*?<\s*\/\s*script\s*>/is', '', $value);
    $value = preg_replace('/<\s*style[^>]*>.*?<\s*\/\s*style\s*>/is', '', $value);
    $allowed = '<b><strong><i><em><u><s><ul><ol><li><p><br><blockquote><code><pre>';
    $value = strip_tags($value, $allowed);
    return trim($value);
    }

    /**
     * Scope for public posts
     */
    public function scopePublic($query)
    {
        return $query->where('visibility', 'public');
    }

    /**
     * Scope: exclude hidden posts
     */
    public function scopeNotHidden($query)
    {
        return $query->where(function($q){
            $q->whereNull('is_hidden')->orWhere('is_hidden', false);
        });
    }

    /**
     * Scope for posts visible to a specific user
     */
    public function scopeVisibleTo($query, User $user)
    {
        return $query->where(function ($q) use ($user) {
            $q->where('visibility', 'public')
                ->orWhere('user_id', $user->id)
                ->orWhere(function ($subQ) use ($user) {
                    $subQ->where('visibility', 'friends')
                        ->whereIn('user_id', $user->following()->pluck('following_id'));
                });
        });
    }

    /**
     * Increment likes count
     */
    public function incrementLikes()
    {
        $this->increment('likes_count');
    }

    /**
     * Decrement likes count
     */
    public function decrementLikes()
    {
        $this->decrement('likes_count');
    }

    /**
     * Increment comments count
     */
    public function incrementComments()
    {
        $this->increment('comments_count');
    }

    /**
     * Decrement comments count
     */
    public function decrementComments()
    {
        $this->decrement('comments_count');
    }

    /**
     * Increment shares count
     */
    public function incrementShares()
    {
        $this->increment('shares_count');
    }

    /**
     * Get human readable time difference
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}
