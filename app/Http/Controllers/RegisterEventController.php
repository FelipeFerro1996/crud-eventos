<?php

namespace App\Http\Controllers;

use App\DataTransferObjects\RegisterForEventDTO;
use App\Http\Requests\RegisterEventRequest;
use App\Models\Event;
use App\Models\Registration;
use App\Services\EventRegistrationService;
use Illuminate\Support\Facades\Auth;

class RegisterEventController extends Controller
{
    public function __construct(
        protected EventRegistrationService $service_registration
    ) {}

    public function register(RegisterEventRequest $request)
    {

        $dto = RegisterForEventDTO::fromArray($request->validated());

        $this->service_registration->register($dto);

        return redirect(route('minhasInscricoes'));

    }

    public function cancel(Registration $registration)
    {

        $this->service_registration->cancel($registration);

        return redirect(route('minhasInscricoes'));

    }

    public function minhasInscricoes()
    {

        $events = $this->service_registration->minhasInscricoes();

        return view('events.inscricoes', ['events' => $events])->with('success', 'Registro efetuado com sucesso!');

    }

    public function eventRegistrations(Event $event){

        if ($event->user_id !== Auth::id()) {
            abort(403);
        }
        
        $registrations = $event->registrations;

        return view('events.eventregistrations', compact('registrations'))->render();

    }
}
