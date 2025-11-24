<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'caption',
        'media_url',
        'media_type',
        'views_count',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'views_count' => 'integer',
    ];

    /**
     * Get the user who created the story
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get story views
     */
    public function views()
    {
        return $this->hasMany(StoryView::class);
    }

    /**
     * Scope to get active stories (not expired)
     */
    public function scopeActive(Builder $query)
    {
        return $query->where('expires_at', '>', now());
    }

    /**
     * Scope to get expired stories
     */
    public function scopeExpired(Builder $query)
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * Check if story is expired
     */
    public function isExpired()
    {
        return $this->expires_at <= now();
    }

    /**
     * Check if user has viewed this story
     */
    public function isViewedBy(User $user)
    {
        return $this->views()->where('user_id', $user->id)->exists();
    }

    /**
     * Mark story as viewed by user
     */
    public function markAsViewedBy(User $user)
    {
        if (! $this->isViewedBy($user)) {
            $this->views()->create(['user_id' => $user->id]);
            $this->increment('views_count');
        }
    }
}
