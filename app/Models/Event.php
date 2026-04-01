<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use BelongsToUser;

    protected $table = 'events';

    protected $fillable = [
        'title',
        'description',
        'event_datetime',
        'location',
        'capacity',
        'status',
    ];

    protected $casts = [
        'event_datetime' => 'datetime',
    ];
}
