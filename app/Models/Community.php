<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Community extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name','slug','description','created_by','status','approved_by','approved_at','cover_image'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function($m){ if(empty($m->slug) && !empty($m->name)) $m->slug = Str::slug($m->name, '-'); });
    }

    public function creator(){ return $this->belongsTo(User::class, 'created_by'); }
    public function approver(){ return $this->belongsTo(User::class, 'approved_by'); }
    public function members(){ return $this->hasMany(CommunityMember::class); }
    public function approvedMembers(){ return $this->hasMany(CommunityMember::class)->where('status','approved'); }

    public function scopeApproved($q){ return $q->where('status','approved'); }
    public function scopePending($q){ return $q->where('status','pending'); }
}
