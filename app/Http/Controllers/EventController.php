<?php

namespace App\Http\Controllers;

use App\DataTransferObjects\EventDTO;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Services\EventService;
use Illuminate\Http\Request;

class EventController extends Controller
{

    public function __construct(
        protected EventService $eventService
    ) 
    {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $events = $this->eventService->list();

        $dados = [
            'events' => $events
        ];

        return view('events.index', $dados);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Show event.
     */
    public function show()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EventRequest $request)
    {
        $eventDTO = EventDTO::fromArray($request->validated());

        $this->eventService->store($eventDTO);

        return redirect()->route('events.index')->with('success', 'Evento criado com sucesso!');;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('events.create', compact('event')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EventRequest $request, Event $event)
    {
        $eventDTO = EventDTO::fromArray($request->validated());

        $this->eventService->update($eventDTO, $event);

        return redirect()->route('events.index')->with('success', 'Evento atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $this->eventService->destroy($event);

        return redirect()->route('events.index')->with('success', 'Evento excluído com sucesso!');
    }

    public function nextEvents(){
        $events = $this->eventService->nextEvents();

        $dados = [
            'events' => $events
        ];

        return view('events.nextEvents', $dados);
    }
}
