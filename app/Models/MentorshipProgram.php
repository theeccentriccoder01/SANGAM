<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MentorshipProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'mentor_id','title','description','faculty','topic','mode','duration_weeks','hours_per_week','capacity','tags','status','approved_at','approved_by','is_closed','closed_at'
    ];

    protected $casts = [
        'tags' => 'array',
        'approved_at' => 'datetime',
        'is_closed' => 'boolean',
        'closed_at' => 'datetime',
    ];

    public function mentor()
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function requests()
    {
        return $this->hasMany(MentorshipRequest::class, 'program_id');
    }

    public function scopeOpen($query)
    {
        return $query->where('is_closed', false);
    }
}
