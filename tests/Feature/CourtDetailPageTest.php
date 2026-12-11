<?php

namespace Tests\Feature;

use App\Models\Court;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CourtDetailPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_court_detail_page_is_displayed(): void
    {
        $court = Court::factory()->create(['name' => 'Court A', 'slug' => 'court-a']);
        $court->rates()->create([
            'day_type' => 'weekend',
            'start_time' => '07:00',
            'end_time' => '12:00',
            'price' => 300000,
        ]);

        $this->get(route('courts.show', 'court-a'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/CourtDetail')
                ->where('courtData.slug', 'court-a')
                ->has('courtData.rates', 1)
                ->where('courtData.rates.0.price', 300000));
    }

    public function test_unknown_court_returns_not_found(): void
    {
        $this->get(route('courts.show', 'court-z'))
            ->assertNotFound();
    }
}
