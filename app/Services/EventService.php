<?php

namespace App\Services;

use App\DataTransferObjects\EventDTO;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class EventService
{
    public function list()
    {
        $events = Event::where('user_id', Auth::id())->paginate(10);

        return $events;
    }

    public function store(EventDTO $dados): Event
    {

        return Event::create($dados->toArray());

    }

    public function update(EventDTO $dados, Event $event): Event
    {

        $event->update($dados->toArray());

        return $event;

    }

    public function destroy(Event $event): bool
    {
        return $event->delete();
    }

    public function nextEvents()
    {
        $events = Event::where('event_datetime', '>=', Carbon::now())
            ->with('inscricaoUsuariosLogado')
            ->orderBy('event_datetime', 'asc')
            ->paginate(10);

        return $events;
    }
}
