<?php

namespace Database\Factories;

use App\Enums\CourtStatus;
use App\Enums\CourtType;
use App\Models\Court;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Court>
 */
class CourtFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Court '.fake()->unique()->randomLetter();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'type' => fake()->randomElement(CourtType::cases()),
            'status' => CourtStatus::Available,
            'image' => '/images/court-indoor.avif',
            'description' => fake()->sentence(),
            'price_offpeak' => 180000,
            'price_peak' => 240000,
            'price_weekend' => 260000,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
