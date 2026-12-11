<?php

namespace Database\Factories;

use App\Enums\MembershipPlanType;
use App\Models\MembershipPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MembershipPlan>
 */
class MembershipPlanFactory extends Factory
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
            'type' => MembershipPlanType::Subscription,
            'price' => fake()->numberBetween(150_000, 900_000),
            'duration_days' => 30,
            'credit_hours' => null,
            'discount_percent' => fake()->numberBetween(0, 15),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the plan sells credit hours instead of a subscription.
     */
    public function credit(float $hours = 10): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => MembershipPlanType::Credit,
            'duration_days' => null,
            'credit_hours' => $hours,
        ]);
    }

    /**
     * Indicate that the plan is no longer sold.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
