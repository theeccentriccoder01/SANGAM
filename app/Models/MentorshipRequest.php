<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MentorshipRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id','student_id','note','status','responded_at'
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function program()
    {
        return $this->belongsTo(MentorshipProgram::class, 'program_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
