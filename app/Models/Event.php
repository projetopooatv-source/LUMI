<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'group_name',
        'event_date',
        'event_time',
        'city',
        'location',
        'description',
        'ticket_url',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }
}