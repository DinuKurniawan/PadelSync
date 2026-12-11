<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsAt = now()->addDay()->setTime(19, 0);

        return [
            'user_id' => User::factory(),
            'court_id' => Court::factory(),
            'code' => 'PS-'.Str::upper(Str::random(8)),
            'status' => BookingStatus::Booked,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addMinutes(90),
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BookingStatus::Cancelled,
        ]);
    }
}
