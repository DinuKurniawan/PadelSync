<?php

namespace Database\Factories;

use App\Enums\PromoDiscountType;
use App\Models\Promo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Promo>
 */
class PromoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'code' => strtoupper(fake()->unique()->bothify('PROMO###')),
            'discount_type' => PromoDiscountType::Percentage,
            'value' => fake()->numberBetween(10, 30),
            'starts_at' => now()->subWeek(),
            'ends_at' => now()->addMonth(),
            'max_uses' => 100,
            'used_count' => 0,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the promo is a fixed-amount discount.
     */
    public function fixed(int $value = 25_000): static
    {
        return $this->state(fn (array $attributes) => [
            'discount_type' => PromoDiscountType::Fixed,
            'value' => $value,
        ]);
    }

    /**
     * Indicate that the promo is no longer available.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
