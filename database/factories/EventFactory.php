<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Event> */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'location' => fake()->randomElement(['Zlín', 'Praha', 'Brno', 'Otrokovice']),
            'starts_at' => now()->addDays(fake()->numberBetween(2, 90))->setTime(18, 0),
            'capacity' => fake()->numberBetween(5, 100),
            'published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['published' => false]);
    }

    public function past(): static
    {
        return $this->state(['starts_at' => now()->subDays(3)]);
    }
}
