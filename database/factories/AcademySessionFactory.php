<?php

namespace Database\Factories;

use App\Models\AcademySession;
use App\Models\Coach;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademySession>
 */
class AcademySessionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsAt = now()->addDays(fake()->numberBetween(1, 21))->setTime(fake()->numberBetween(8, 20), 0);

        return [
            'coach_id' => Coach::factory(),
            'title' => fake()->randomElement(['Kelas pemula', 'Klinik smash', 'Americano malam', 'Mexicano akhir pekan']),
            'type' => fake()->randomElement(['class', 'americano', 'mexicano']),
            'starts_at' => $startsAt,
            'ends_at' => (clone $startsAt)->addMinutes(90),
            'max_participants' => fake()->randomElement([8, 12, 16]),
            'price' => fake()->numberBetween(5, 25) * 10000,
            'status' => 'scheduled',
        ];
    }
}
