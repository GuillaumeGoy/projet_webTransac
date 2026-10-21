<?php

namespace Database\Factories;

use App\Models\Tournoi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tournoi>
 */
class TournoiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [


            'user_id' => User::factory(),
            'tour_name' => fake()->sentence(6),
            'location_name' => fake()->sentence(3),
            'json_location' => 'tournaments/' . fake()->uuid() . '.json',
            'locked' => fake()->boolean
        ];
    }

    public function noStarted(): static
    {
        return $this->state(fn() => ['locked' => false]);
    }
}
