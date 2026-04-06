<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Certifique-se de que existem usuários e eventos para associar às inscrições
        if (User::count() === 0) {
            User::factory()->count(5)->create();
        }
        if (Event::count() === 0) {
            Event::factory()->count(10)->create();
        }

        $users = User::all();
        $events = Event::all();

        // Para cada evento, tente criar algumas inscrições
        $events->each(function ($event) use ($users) {
            // Limita o número de inscrições para não exceder a capacidade
            $numberOfRegistrations = min($event->capacity, rand(1, $users->count()));

            $users->random($numberOfRegistrations)->each(function ($user) use ($event) {
                // Evita inscrições duplicadas
                if (!Registration::where('user_id', $user->id)->where('event_id', $event->id)->exists()) {
                    Registration::factory()->create([
                        'user_id' => $user->id,
                        'event_id' => $event->id,
                    ]);
                }
            });
        });
    }
}
