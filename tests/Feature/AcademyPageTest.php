<?php

namespace Tests\Feature;

use App\Models\AcademySession;
use App\Models\Coach;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AcademyPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_academy_page_lists_active_coaches_and_upcoming_sessions(): void
    {
        $coach = Coach::factory()->create(['name' => 'Raka Pradipta']);
        AcademySession::factory()->for($coach)->create([
            'title' => 'Klinik smash',
            'starts_at' => now()->addDay(),
        ]);
        Coach::factory()->inactive()->create(['name' => 'Coach Libur']);

        $this->get(route('academy.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Academy')
                ->has('coaches', 1)
                ->where('coaches.0.name', 'Raka Pradipta')
                ->has('sessions', 1)
                ->where('sessions.0.title', 'Klinik smash')
            );
    }
}
