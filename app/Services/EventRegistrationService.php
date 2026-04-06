<?php

namespace App\Services;

use App\DataTransferObjects\RegisterForEventDTO;
use App\Models\Event;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class EventRegistrationService
{
    public function register(RegisterForEventDTO $dto): Registration
    {
        $event = Event::find($dto->event_id);

        if (! $event) {
            throw ValidationException::withMessages([
                'event_id' => 'Evento não encontrado.',
            ]);
        }

        if (Registration::where('user_id', Auth::id())->where('event_id', $event->id)->exists()) {
            throw ValidationException::withMessages([
                'event_id' => 'Você já está inscrito neste evento.',
            ]);
        }

        if ($event->capacity !== null && $event->registrations->count() >= $event->capacity) {
            throw ValidationException::withMessages([
                'event_id' => 'Este evento está lotado.',
            ]);
        }

        if (Carbon::parse($event->event_datetime)->isPast()) {
            throw ValidationException::withMessages([
                'event_id' => 'Não é possível se inscrever em eventos que já aconteceram.',
            ]);
        }

        return Registration::create([
            'event_id' => $event->id,
        ]);
    }

    public function cancel(Registration $registration): bool
    {
        return $registration->delete();
    }

    public function minhasInscricoes()
    {

        return Auth::user()->minhasInscricoes()->paginate(10);

    }
}
