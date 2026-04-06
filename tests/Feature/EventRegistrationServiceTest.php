<?php

use App\DataTransferObjects\RegisterForEventDTO;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Services\EventRegistrationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = new EventRegistrationService();
});

it("should register a user for an event", function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(["capacity" => 10]);
    
    $this->actingAs($user);

    $dto = new RegisterForEventDTO(
        event_id: $event->id,
    );

    $registration = $this->service->register($dto);

    expect($registration)->toBeInstanceOf(Registration::class);
    expect($registration->user_id)->toBe($user->id);
    expect($registration->event_id)->toBe($event->id);
    $this->assertDatabaseHas("registrations", [
        "user_id" => $user->id,
        "event_id" => $event->id,
    ]);
});

it("should not allow registration if the event is full", function () {
    $userTryingToRegister = User::factory()->create();
    $userFillingCapacity = User::factory()->create();
    $event = Event::factory()->create(["capacity" => 1]);

    $this->actingAs($userFillingCapacity);

    Registration::create([
        "event_id" => $event->id,
    ]);

    $this->actingAs($userTryingToRegister);

    $dto = RegisterForEventDTO::fromArray([
        'event_id' => $event->id,
    ]);

    $this->service->register($dto);
})->throws(ValidationException::class, "Este evento está lotado.");

it("should not allow duplicate registration for the same event", function () {
    $user = User::factory()->create();
    $event = Event::factory()->create();

    $this->actingAs($user);

    Registration::create([
        "event_id" => $event->id,
    ]);

    $dto = new RegisterForEventDTO(
        event_id: $event->id,
    );

    $this->service->register($dto);
})->throws(ValidationException::class, "Você já está inscrito neste evento.");

it("should not allow registration for a past event", function () {
    $user = User::factory()->create();
    $event = Event::factory()->create([
        "event_datetime" => Carbon::now()->subDay(),
    ]);

    $this->actingAs($user); // Simula o usuário logado

    $dto = new RegisterForEventDTO(
        event_id: $event->id,
    );

    $this->service->register($dto);
})->throws(ValidationException::class, "Não é possível se inscrever em eventos que já aconteceram.");

it("should cancel a user's registration for an event", function () {
    $user = User::factory()->create();
    $event = Event::factory()->create();

    $this->actingAs($user);

    $registration = Registration::create([
        "event_id" => $event->id,
    ]);

    $result = $this->service->cancel($registration);

    expect($result)->toBeTrue();
    $this->assertDatabaseMissing("registrations", [
        "id" => $registration->id,
    ]);
});