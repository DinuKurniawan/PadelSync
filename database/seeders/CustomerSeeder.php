<?php

namespace Database\Seeders;

use App\Enums\MembershipPlanType;
use App\Models\MembershipPlan;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Seed the membership catalog, promo codes and demo customers.
     */
    public function run(): void
    {
        $reguler = MembershipPlan::create([
            'name' => 'Reguler Bulanan',
            'type' => MembershipPlanType::Subscription,
            'price' => 350_000,
            'duration_days' => 30,
            'discount_percent' => 10,
            'is_active' => true,
        ]);

        $premium = MembershipPlan::create([
            'name' => 'Premium Bulanan',
            'type' => MembershipPlanType::Subscription,
            'price' => 650_000,
            'duration_days' => 30,
            'discount_percent' => 15,
            'is_active' => true,
        ]);

        $creditSmall = MembershipPlan::create([
            'name' => 'Top Up 10 Jam',
            'type' => MembershipPlanType::Credit,
            'price' => 300_000,
            'credit_hours' => 10,
            'discount_percent' => 5,
            'is_active' => true,
        ]);

        $creditLarge = MembershipPlan::create([
            'name' => 'Top Up 20 Jam',
            'type' => MembershipPlanType::Credit,
            'price' => 550_000,
            'credit_hours' => 20,
            'discount_percent' => 10,
            'is_active' => true,
        ]);

        Promo::create([
            'name' => 'Grand Opening',
            'code' => 'GRANDOPENING',
            'discount_type' => 'percentage',
            'value' => 20,
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
            'max_uses' => 200,
            'used_count' => 0,
            'is_active' => true,
        ]);

        Promo::create([
            'name' => 'Diskon Jam Sepi',
            'code' => 'SEPI25',
            'discount_type' => 'fixed',
            'value' => 25_000,
            'max_uses' => null,
            'used_count' => 0,
            'is_active' => true,
        ]);

        Promo::create([
            'name' => 'Weekend Seru',
            'code' => 'WEEKEND15',
            'discount_type' => 'percentage',
            'value' => 15,
            'starts_at' => now(),
            'ends_at' => now()->addWeeks(2),
            'max_uses' => 100,
            'used_count' => 12,
            'is_active' => true,
        ]);

        $demo = User::query()->where('email', 'customer@padsync.test')->first();

        if ($demo) {
            $demo->update([
                'phone' => '081234567890',
                'membership_plan_id' => $premium->id,
                'membership_expires_at' => now()->addDays(20),
            ]);
            $demo->forceFill(['wallet_balance' => 6])->save();

            $demo->walletTransactions()->create([
                'amount' => 6,
                'description' => 'Bonus saldo grand opening',
            ]);
        }

        $plans = [$reguler, $premium, $creditSmall, $creditLarge];

        foreach (User::factory()->count(7)->create() as $index => $customer) {
            $plan = $index === 5 ? null : $plans[$index % count($plans)];
            $hours = fake()->randomElement([0, 2, 4, 8]);

            $customer->update([
                'phone' => fake()->phoneNumber(),
                'is_active' => $index !== 6,
                'membership_plan_id' => $plan?->id,
                'membership_expires_at' => $plan?->type === MembershipPlanType::Subscription
                    ? now()->addDays($plan->duration_days)
                    : null,
            ]);
            $customer->forceFill(['wallet_balance' => $hours])->save();

            if ($hours > 0) {
                $customer->walletTransactions()->create([
                    'amount' => $hours,
                    'description' => 'Top up saldo jam',
                ]);
            }
        }
    }
}
