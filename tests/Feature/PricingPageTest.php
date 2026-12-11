<?php

namespace Tests\Feature;

use App\Models\AddOn;
use App\Models\Court;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PricingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_pricing_page_is_displayed(): void
    {
        Court::factory()->create(['name' => 'Court A', 'slug' => 'court-a']);
        AddOn::factory()->create(['is_active' => true]);

        $this->get(route('pricing.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Pricing')
                ->has('courts', 1)
                ->has('addOns', 1)
            );
    }
}
