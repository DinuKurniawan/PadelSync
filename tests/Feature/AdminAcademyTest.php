<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AcademySession;
use App\Models\Coach;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class AdminAcademyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_academy_page(): void
    {
        $admin = $this->admin();
        $coach = Coach::factory()->create();
        $session = AcademySession::factory()->for($coach)->create();
        $session->players()->attach(User::factory()->create());
        Tournament::factory()->create();

        $this->actingAs($admin)
            ->get('/admin/academy')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Academy')
                ->has('coaches', 1)
                ->has('sessions', 1)
                ->has('sessions.0.players', 1)
                ->has('tournaments', 1)
            );
    }

    public function test_admin_can_manage_coaches(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/coaches', [
            'name' => 'Coach Nadia',
            'email' => 'nadia@padsync.test',
            'phone' => '081234567890',
            'specialty' => 'Teknik dasar',
            'rate_per_session' => 175000,
            'is_active' => true,
        ])->assertSessionHasNoErrors();

        $coach = Coach::where('name', 'Coach Nadia')->firstOrFail();
        $this->assertTrue($coach->is_active);

        $this->actingAs($admin)->patch("/admin/coaches/{$coach->id}", [
            'name' => 'Coach Nadia Putri',
            'rate_per_session' => 200000,
            'is_active' => true,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('coaches', [
            'id' => $coach->id,
            'name' => 'Coach Nadia Putri',
            'rate_per_session' => 200000,
        ]);

        $this->actingAs($admin)->delete("/admin/coaches/{$coach->id}")->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('coaches', ['id' => $coach->id]);
    }

    public function test_session_player_registration_respects_quota(): void
    {
        $admin = $this->admin();
        $session = AcademySession::factory()->create(['max_participants' => 2]);
        $players = User::factory()->count(3)->create();

        $this->actingAs($admin)
            ->post("/admin/academy-sessions/{$session->id}/players", ['user_id' => $players[0]->id])
            ->assertSessionHasNoErrors();
        $this->actingAs($admin)
            ->post("/admin/academy-sessions/{$session->id}/players", ['user_id' => $players[1]->id])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post("/admin/academy-sessions/{$session->id}/players", ['user_id' => $players[2]->id])
            ->assertSessionHasErrors('user_id');

        $this->assertCount(2, $session->players()->get());
    }

    public function test_tournament_registration_falls_back_to_waitlist_and_confirmation_is_capped(): void
    {
        $admin = $this->admin();
        $tournament = Tournament::factory()->create(['max_participants' => 2]);
        $players = User::factory()->count(3)->create();

        foreach ($players as $player) {
            $this->actingAs($admin)
                ->post("/admin/tournaments/{$tournament->id}/registrations", ['user_id' => $player->id])
                ->assertSessionHasNoErrors();
        }

        $this->assertSame(2, $tournament->registrations()->where('status', 'confirmed')->count());

        $waitlisted = $tournament->registrations()->where('status', 'waitlisted')->firstOrFail();

        $this->actingAs($admin)
            ->patch("/admin/tournaments/{$tournament->id}/registrations/{$waitlisted->id}", ['status' => 'confirmed'])
            ->assertSessionHasErrors('status');

        $confirmed = $tournament->registrations()->where('status', 'confirmed')->firstOrFail();

        $this->actingAs($admin)
            ->patch("/admin/tournaments/{$tournament->id}/registrations/{$confirmed->id}", ['status' => 'cancelled'])
            ->assertSessionHasNoErrors();
        $this->actingAs($admin)
            ->patch("/admin/tournaments/{$tournament->id}/registrations/{$waitlisted->id}", ['status' => 'confirmed'])
            ->assertSessionHasNoErrors();

        $this->assertSame('confirmed', $waitlisted->refresh()->status);
    }

    public function test_bracket_scores_crown_a_winner(): void
    {
        $admin = $this->admin();
        $tournament = Tournament::factory()->create();

        foreach (User::factory()->count(2)->create() as $player) {
            TournamentRegistration::factory()->confirmed()->create([
                'tournament_id' => $tournament->id,
                'user_id' => $player->id,
            ]);
        }

        $this->actingAs($admin)
            ->post("/admin/tournaments/{$tournament->id}/bracket")
            ->assertSessionHasNoErrors();

        $bracket = $tournament->refresh()->bracket;
        $match = $bracket[0]['matches'][0];

        $this->assertNotNull($match['player_one']);
        $this->assertNotNull($match['player_two']);

        $this->actingAs($admin)
            ->patch("/admin/tournaments/{$tournament->id}/scores", [
                'round' => 1,
                'match' => 0,
                'score_one' => 6,
                'score_two' => 3,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(
            $match['player_one'],
            $tournament->refresh()->bracket[0]['matches'][0]['winner'],
        );
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => UserRole::Admin]);
    }
}
