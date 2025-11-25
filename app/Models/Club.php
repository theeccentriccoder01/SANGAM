<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','slug','short_description','description','logo_image','cover_image',
        'faculty_name', 'president_user_id','faculty_advisor_user_id','is_active',
        'events_json','gallery_json'
    ];
    
    // Casts
    protected $casts = [
        'is_active' => 'boolean',
        'events_json' => 'array',
        'gallery_json' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function($club){
            if (empty($club->slug)) {
                $base = Str::slug($club->name);
                $slug = $base; $i=1;
                while (static::where('slug',$slug)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $club->slug = $slug;
            }
        });
    }

    public function president()
    {
        return $this->belongsTo(User::class, 'president_user_id');
    }

    public function facultyAdvisor()
    {
        return $this->belongsTo(User::class, 'faculty_advisor_user_id');
    }

    public function memberships()
    {
        return $this->hasMany(ClubMembership::class);
    }

    public function activeMembers()
    {
        return $this->memberships()->where('status','active');
    }

    public function applications()
    {
        return $this->hasMany(ClubApplication::class);
    }

    public function hasPendingApplicationFor(int $userId): bool
    {
        return $this->applications()
            ->where('user_id',$userId)
            ->where('status','pending')
            ->whereNull('withdrawn_at')
            ->exists();
    }

    public function isMember(int $userId): bool
    {
        return $this->memberships()
            ->where('user_id',$userId)
            ->where('status','active')
            ->exists();
    }
}
