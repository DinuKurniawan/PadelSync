<?php

namespace Database\Factories;

use App\Enums\AddOnCategory;
use App\Models\AddOn;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AddOn>
 */
class AddOnFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'category' => fake()->randomElement(AddOnCategory::cases()),
            'price' => fake()->numberBetween(1, 20) * 5000,
            'unit' => 'per sesi',
            'stock' => fake()->numberBetween(0, 20),
            'is_active' => true,
        ];
    }
}
