<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class CustomerPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_section_pages_render(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get('/bookings')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('User/Bookings')
            );

        $this->actingAs($customer)
            ->get('/matches')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('User/Matches')
            );
    }

    public function test_guest_cannot_access_customer_pages(): void
    {
        $this->get('/bookings')->assertRedirect('/login');
    }
}
