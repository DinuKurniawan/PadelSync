<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Holiday;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_settings_page(): void
    {
        Holiday::create(['date' => '2026-12-25', 'name' => 'Natal']);

        $this->actingAs($this->admin())
            ->get('/admin/settings')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Settings')
                ->has('hours', 7)
                ->has('holidays', 1)
                ->has('staff', 1)
                ->has('roles', 2)
            );
    }

    public function test_admin_can_save_operating_hours(): void
    {
        $admin = $this->admin();

        $hours = collect(range(1, 7))
            ->map(fn (int $day): array => [
                'day' => $day,
                'is_closed' => $day === 7,
                'opens_at' => '08:00',
                'closes_at' => '21:00',
            ])
            ->all();

        $this->actingAs($admin)
            ->put('/admin/settings/hours', ['hours' => $hours])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('operating_hours', [
            'day' => 1,
            'is_closed' => false,
            'opens_at' => '08:00',
            'closes_at' => '21:00',
        ]);
        $this->assertDatabaseHas('operating_hours', [
            'day' => 7,
            'is_closed' => true,
            'opens_at' => null,
        ]);
    }

    public function test_closing_time_must_be_after_opening_time(): void
    {
        $admin = $this->admin();

        $hours = collect(range(1, 7))
            ->map(fn (int $day): array => [
                'day' => $day,
                'is_closed' => false,
                'opens_at' => '22:00',
                'closes_at' => '08:00',
            ])
            ->all();

        $this->actingAs($admin)
            ->put('/admin/settings/hours', ['hours' => $hours])
            ->assertSessionHasErrors('hours');
    }

    public function test_admin_can_manage_holidays(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/settings/holidays', [
                'date' => '2026-12-25',
                'name' => 'Natal',
            ])
            ->assertSessionHasNoErrors();

        $holiday = Holiday::where('name', 'Natal')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/settings/holidays', [
                'date' => '2026-12-25',
                'name' => 'Duplikat',
            ])
            ->assertSessionHasErrors('date');

        $this->actingAs($admin)
            ->delete("/admin/settings/holidays/{$holiday->id}")
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('holidays', ['id' => $holiday->id]);
    }

    public function test_admin_can_create_and_update_staff_access(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/settings/staff', [
                'name' => 'Kasir Depan',
                'email' => 'kasir@padsync.test',
                'password' => 'Password123',
                'role' => UserRole::FrontDesk->value,
            ])
            ->assertSessionHasNoErrors();

        $staff = User::where('email', 'kasir@padsync.test')->firstOrFail();
        $this->assertSame(UserRole::FrontDesk, $staff->role);
        $this->assertNotNull($staff->email_verified_at);

        $this->actingAs($admin)
            ->patch("/admin/settings/staff/{$staff->id}", [
                'role' => UserRole::Admin->value,
                'is_active' => true,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(UserRole::Admin, $staff->refresh()->role);

        $this->actingAs($admin)
            ->patch("/admin/settings/staff/{$staff->id}", [
                'role' => UserRole::Admin->value,
                'is_active' => false,
            ])
            ->assertSessionHasNoErrors();

        $this->assertFalse($staff->refresh()->is_active);
    }

    public function test_admin_cannot_downgrade_their_own_account(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patch("/admin/settings/staff/{$admin->id}", [
                'role' => UserRole::FrontDesk->value,
                'is_active' => true,
            ])
            ->assertSessionHasErrors('staff');

        $this->assertSame(UserRole::Admin, $admin->refresh()->role);
    }

    public function test_front_desk_only_reaches_schedule_and_bookings(): void
    {
        $frontDesk = User::factory()->create(['role' => UserRole::FrontDesk]);

        $this->actingAs($frontDesk)->get('/admin')->assertRedirect('/admin/bookings');
        $this->actingAs($frontDesk)->get('/admin/bookings')->assertOk();

        $this->actingAs($frontDesk)->get('/admin/settings')->assertForbidden();
        $this->actingAs($frontDesk)->get('/admin/finance')->assertForbidden();
        $this->actingAs($frontDesk)->get('/admin/customers')->assertForbidden();

        $this->actingAs($frontDesk)
            ->put('/admin/settings/hours', ['hours' => []])
            ->assertForbidden();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => UserRole::Admin]);
    }
}
