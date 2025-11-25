<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClubApplicationEvent extends Model
{
    use HasFactory;

    public $timestamps = false; // created_at only

    protected $fillable = ['application_id','type','actor_id','meta','created_at'];

    protected $casts = [
        'meta' => 'array',
        'created_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(ClubApplication::class, 'application_id');
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
