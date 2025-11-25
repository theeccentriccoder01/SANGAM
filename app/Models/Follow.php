<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Follow extends Model
{
    use HasFactory;

    protected $fillable = [
        'follower_id',
        'following_id',
    ];

    /**
     * Get the follower user
     */
    public function follower()
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    /**
     * Get the following user
     */
    public function following()
    {
        return $this->belongsTo(User::class, 'following_id');
    }

    /**
     * Prevent duplicate follows
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($follow) {
            // Prevent self-follow
            if ($follow->follower_id === $follow->following_id) {
                return false;
            }
        });
    }
}
