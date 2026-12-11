<?php

namespace Tests\Feature;

use App\Enums\MembershipPlanType;
use App\Models\MembershipPlan;
use App\Models\Promo;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class MembershipPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_sees_active_plan_wallet_and_vouchers(): void
    {
        $plan = MembershipPlan::factory()->create([
            'name' => 'Premium Bulanan',
            'type' => MembershipPlanType::Subscription,
            'discount_percent' => 15,
        ]);
        $topUpPlan = MembershipPlan::factory()->credit(10)->create([
            'name' => 'Top Up 10 Jam',
            'price' => 300_000,
        ]);
        MembershipPlan::factory()->credit(20)->inactive()->create();

        $customer = User::factory()->create([
            'membership_plan_id' => $plan->id,
            'membership_expires_at' => now()->addDays(20),
            'wallet_balance' => 6,
        ]);

        WalletTransaction::factory()->create([
            'user_id' => $customer->id,
            'amount' => 6,
            'description' => 'Bonus saldo grand opening',
        ]);

        $runningPromo = Promo::factory()->create(['code' => 'GRANDOPENING']);
        Promo::factory()->inactive()->create();
        Promo::factory()->create([
            'starts_at' => now()->subMonth(),
            'ends_at' => now()->subDay(),
        ]);

        $this->actingAs($customer)
            ->get('/membership')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('User/Membership')
                ->where('membership.status', 'active')
                ->where('membership.plan.name', 'Premium Bulanan')
                ->where('membership.days_left', 20)
                ->where('membership.benefits.0.label', 'Diskon 15% dari tarif lapangan')
                ->where('wallet.balance', 6)
                ->has('wallet.transactions', 1)
                ->where('wallet.transactions.0.description', 'Bonus saldo grand opening')
                ->has('vouchers', 1)
                ->where('vouchers.0.code', $runningPromo->code)
                ->has('topUpOptions', 1)
                ->where('topUpOptions.0.id', $topUpPlan->id)
            );
    }

    public function test_customer_without_membership_sees_empty_state(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get('/membership')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('membership.status', 'none')
                ->where('membership.plan', null)
                ->where('wallet.balance', 0)
                ->has('wallet.transactions', 0)
                ->has('vouchers', 0)
                ->has('topUpOptions', 0)
            );
    }

    public function test_guest_cannot_access_membership_page(): void
    {
        $this->get('/membership')->assertRedirect('/login');
    }
}
