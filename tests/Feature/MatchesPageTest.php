<?php

namespace Tests\Feature;

use App\Models\AcademySession;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class MatchesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_sees_registered_events_level_and_match_history(): void
    {
        $player = User::factory()->create(['level' => 'silver']);
        $opponent = User::factory()->create(['name' => 'Rival']);

        $openPlay = AcademySession::factory()->create([
            'title' => 'Americano malam',
            'type' => 'americano',
            'starts_at' => now()->addDays(2),
        ]);
        $openPlay->players()->attach($player);

        AcademySession::factory()->create([
            'type' => 'class',
            'starts_at' => now()->addDays(3),
        ])->players()->attach($player);

        $tournament = Tournament::factory()->create([
            'name' => 'Community Cup',
            'starts_at' => now()->addDays(5),
        ]);
        TournamentRegistration::factory()->confirmed()->create([
            'tournament_id' => $tournament->id,
            'user_id' => $player->id,
        ]);

        $finished = Tournament::factory()->create([
            'name' => 'Rookie Cup',
            'starts_at' => now()->subWeek(),
            'status' => 'completed',
            'bracket' => [[
                'round' => 1,
                'matches' => [[
                    'player_one' => $player->id,
                    'player_two' => $opponent->id,
                    'score_one' => 6,
                    'score_two' => 4,
                    'winner' => $player->id,
                ]],
            ]],
        ]);
        TournamentRegistration::factory()->confirmed()->create([
            'tournament_id' => $finished->id,
            'user_id' => $player->id,
        ]);

        $this->actingAs($player)
            ->get('/matches')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('User/Matches')
                ->where('level.key', 'silver')
                ->where('level.label', 'Silver')
                ->has('events', 2)
                ->where('events.0.title', 'Americano malam')
                ->where('events.1.title', 'Community Cup')
                ->has('matches', 1)
                ->where('matches.0.opponent', 'Rival')
                ->where('matches.0.score', '6–4')
                ->where('matches.0.won', true)
                ->where('stats.matches_played', 1)
                ->where('stats.wins', 1)
                ->where('stats.win_rate', 100)
            );
    }

    public function test_guest_cannot_access_matches_page(): void
    {
        $this->get('/matches')->assertRedirect('/login');
    }
}
