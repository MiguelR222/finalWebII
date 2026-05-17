<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgressEntryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'challenge_id'  => Challenge::factory(),
            'user_id'       => User::factory(),
            'progress_date' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'notes'         => $this->faker->optional(0.6)->sentence(),
            'completed'     => $this->faker->boolean(80),
        ];
    }
}