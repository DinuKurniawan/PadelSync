<?php

namespace Database\Factories;

use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tournament>
 */
class TournamentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'PadelSync '.fake()->randomElement(['Open', 'Community Cup', 'Rookie Cup']).' #'.fake()->numberBetween(1, 9),
            'level' => fake()->randomElement(['beginner', 'intermediate', 'advanced', 'open']),
            'starts_at' => now()->addDays(fake()->numberBetween(3, 30))->setTime(9, 0),
            'entry_fee' => fake()->numberBetween(10, 40) * 10000,
            'max_participants' => 16,
            'status' => 'open',
            'bracket' => null,
        ];
    }
}
