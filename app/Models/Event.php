<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'date',
        'time',
        'location',
        'image_url',
        'category',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'datetime:Y-m-d',
            'status' => 'boolean',
        ];
    }

    /**
     * Relationships
     */

    /**
     * User who created this event
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scopes for common queries
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->format('Y-m-d'));
    }

    public function scopePast($query)
    {
        return $query->where('date', '<', now()->format('Y-m-d'));
    }

    /**
     * Accessors
     */
    public function getFormattedDateAttribute()
    {
        return $this->date ? $this->date->format('M d, Y') : null;
    }

    public function getIsUpcomingAttribute()
    {
        return $this->date && $this->date->gte(now());
    }

    /**
     * Available categories used by admin UI and API filters
     */
    public static function categories(): array
    {
        return ['work','study','personal','sport','other'];
    }
}
