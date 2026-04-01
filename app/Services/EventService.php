<?php 

namespace App\Services;

use App\DataTransferObjects\EventDTO;
use App\Models\Event;

class EventService
{

    public function list(){
        $events = Event::paginate(10);
        return $events;
    }

    public function store(EventDTO $dados): Event{

        return Event::create($dados->toArray());

    }

    public function update(EventDTO $dados, Event $event): Event{

        $event->update($dados->toArray());

        return $event;

    }

    public function destroy(Event $event): bool
    {
        return $event->delete();
    }

}