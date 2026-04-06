<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Certifique-se de que existem usuários para associar aos eventos
        if (User::count() === 0) {
            User::factory()->count(5)->create();
        }

        // Cria 20 eventos, associando-os a usuários existentes aleatoriamente
        Event::factory()->count(20)->create();
    }
}