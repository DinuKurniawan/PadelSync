<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\MembershipPlan;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class AdminCustomersTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_customers_module(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $plan = MembershipPlan::factory()->create(['name' => 'Premium Bulanan']);
        User::factory()->create([
            'role' => UserRole::Customer,
            'membership_plan_id' => $plan->id,
            'membership_expires_at' => now()->addMonth(),
            'wallet_balance' => 4,
        ]);
        Promo::factory()->create();

        $this->actingAs($admin)
            ->get('/admin/customers')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Customers')
                ->has('customers.data', 1)
                ->where('customers.data.0.name', User::query()->where('role', UserRole::Customer)->value('name'))
                ->has('plans', 1)
                ->has('promos', 1)
                ->where('stats.total_customers', 1)
                ->where('stats.active_members', 1)
                ->where('filters.search', '')
            );
    }

    public function test_customer_cannot_access_customers_module(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);

        $this->actingAs($customer)->get('/admin/customers')->assertForbidden();
    }

    public function test_admin_can_set_customer_level(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $customer = User::factory()->create(['role' => UserRole::Customer]);

        $this->actingAs($admin)
            ->patch("/admin/customers/{$customer->id}/level", ['level' => 'gold'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('gold', $customer->fresh()->level);
    }

    public function test_customer_directory_can_be_searched(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        User::factory()->create(['name' => 'Hanna Putri', 'role' => UserRole::Customer]);
        User::factory()->create(['name' => 'Dedi Kurniawan', 'role' => UserRole::Customer]);

        $this->actingAs($admin)
            ->get('/admin/customers?search=Hanna')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->has('customers.data', 1)
                ->where('customers.data.0.name', 'Hanna Putri')
                ->where('filters.search', 'Hanna')
            );
    }

    public function test_admin_can_create_subscription_and_credit_plans(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->post('/admin/customers/plans', [
                'name' => 'Premium Bulanan',
                'type' => 'subscription',
                'price' => 650_000,
                'duration_days' => 30,
                'discount_percent' => 15,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->post('/admin/customers/plans', [
                'name' => 'Top Up 10 Jam',
                'type' => 'credit',
                'price' => 300_000,
                'credit_hours' => 10,
                'discount_percent' => 5,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('membership_plans', [
            'name' => 'Premium Bulanan',
            'type' => 'subscription',
            'duration_days' => 30,
            'credit_hours' => null,
        ]);

        $this->assertDatabaseHas('membership_plans', [
            'name' => 'Top Up 10 Jam',
            'type' => 'credit',
            'duration_days' => null,
            'credit_hours' => 10,
        ]);
    }

    public function test_admin_can_create_promo_code(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->post('/admin/customers/promos', [
                'name' => 'Grand Opening',
                'code' => 'grandopening',
                'discount_type' => 'percentage',
                'value' => 20,
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addMonth()->toDateString(),
                'max_uses' => 200,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('promos', [
            'name' => 'Grand Opening',
            'code' => 'GRANDOPENING',
            'discount_type' => 'percentage',
            'value' => 20,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_top_up_customer_wallet(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $customer = User::factory()->create([
            'role' => UserRole::Customer,
            'wallet_balance' => 1,
        ]);

        $this->actingAs($admin)
            ->post("/admin/customers/{$customer->id}/top-up", [
                'amount' => 2.5,
                'description' => 'Top up tunai',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(3.5, $customer->fresh()->wallet_balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $customer->id,
            'amount' => 2.5,
            'description' => 'Top up tunai',
        ]);
    }

    public function test_assigning_credit_plan_adds_hours_to_wallet(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $plan = MembershipPlan::factory()->credit(10)->create(['name' => 'Top Up 10 Jam']);

        $this->actingAs($admin)
            ->post("/admin/customers/{$customer->id}/membership", [
                'membership_plan_id' => $plan->id,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $customer->refresh();

        $this->assertSame($plan->id, $customer->membership_plan_id);
        $this->assertNull($customer->membership_expires_at);
        $this->assertSame(10.0, $customer->wallet_balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $customer->id,
            'amount' => 10,
        ]);
    }

    public function test_admin_can_suspend_customer_and_toggle_promo(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $customer = User::factory()->create([
            'role' => UserRole::Customer,
            'is_active' => true,
        ]);
        $promo = Promo::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch("/admin/customers/{$customer->id}/status")
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->patch("/admin/customers/promos/{$promo->id}/toggle")
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertFalse($customer->fresh()->is_active);
        $this->assertFalse($promo->fresh()->is_active);
    }

    public function test_admin_cannot_top_up_another_admin_account(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $otherAdmin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->post("/admin/customers/{$otherAdmin->id}/top-up", ['amount' => 1])
            ->assertNotFound();
    }
}
