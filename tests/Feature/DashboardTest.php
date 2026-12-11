<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_dashboard_shows_next_upcoming_booking_and_wallet_balance(): void
    {
        $user = User::factory()->create(['wallet_balance' => 7.5]);
        $court = Court::factory()->create(['name' => 'Court 1']);

        Booking::factory()->for($user)->for($court)->create([
            'code' => 'PS-PAST',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->subDay()->addHour(),
        ]);
        Booking::factory()->for($user)->for($court)->cancelled()->create([
            'code' => 'PS-CANCELLED',
            'starts_at' => now()->addHours(2),
            'ends_at' => now()->addHours(4),
        ]);
        Booking::factory()->for($user)->for($court)->create([
            'code' => 'PS-NEXT',
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addMinutes(90),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('User/Dashboard')
                ->where('nextBooking.code', 'PS-NEXT')
                ->where('nextBooking.court', 'Court 1')
                ->where('wallet.balance', 7.5)
            );
    }

    public function test_dashboard_without_upcoming_booking_returns_empty_ticket(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('User/Dashboard')
                ->where('nextBooking', null)
                ->where('wallet.balance', 0)
            );
    }
}
