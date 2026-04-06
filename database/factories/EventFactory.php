<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Event::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'event_datetime' => Carbon::now()->addDays($this->faker->numberBetween(1, 30)),
            'location' => $this->faker->address,
            'capacity' => $this->faker->numberBetween(10, 100),
            'status' => $this->faker->randomElement(['active', 'cancelled']),
        ];
    }
}
