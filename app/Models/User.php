<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'username',
    'email',
    'password',
    'date_of_birth',
    'country',
    'state',
    'city',
    'preferred_language',
    'avatar',
    'bio',
    'is_private',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public function fandoms(): BelongsToMany
    {
        return $this->belongsToMany(Fandom::class)
            ->withPivot('joined_at')
            ->withTimestamps();
    }
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
public function likes(): HasMany
{
    return $this->hasMany(Like::class);
}

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'is_private' => 'boolean',
        ];
    }
}
