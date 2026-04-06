<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Event extends Model
{
    use BelongsToUser;
    use HasFactory;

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

    public function getDataFormatadaAttribute()
    {
        return Carbon::parse($this->event_datetime)->format('d/m/Y H:i');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class, 'event_id', 'id');
    }

    public function inscricaoUsuariosLogado()
    {
        return $this->hasOne(Registration::class, 'event_id')
            ->where('user_id', Auth::id());
    }
}
