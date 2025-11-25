<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClubApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'club_id','user_id','name_snapshot','motivation','participation_choice','whatsapp_opt_in','status','processed_by','processed_at','withdrawn_at'
    ];

    // Backward accessor for legacy template usage
    public function getCanParticipateAttribute()
    {
        return $this->participation_choice; // yes|no|maybe or null
    }

    protected $casts = [
        'processed_at' => 'datetime',
    'withdrawn_at' => 'datetime',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }


    // Scopes
    public function scopePending($query)
    {
    return $query->where('status','pending')->whereNull('withdrawn_at');
    }
    public function scopeApproved($query)
    {
        return $query->where('status','approved');
    }
    public function scopeRejected($query)
    {
        return $query->where('status','rejected');
    }

    public function scopeActivePending($query)
    {
        return $query->where('status','pending')->whereNull('withdrawn_at');
    }

}
