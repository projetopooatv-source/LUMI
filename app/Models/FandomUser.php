
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FandomUser extends Model
{
    protected $table = 'fandom_user';

    protected $fillable = [
        'user_id',
        'fandom_id',
        'joined_at',
    ];
}
