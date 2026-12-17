<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fandom extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'artist_name',
        'fandom_name',
        'description',
        'cover_image',
        'profile_image',
        'is_active',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('joined_at')
            ->withTimestamps();
    }
}