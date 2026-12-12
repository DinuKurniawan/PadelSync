<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'password',
                'password' => 'NewPassword123',
                'password_confirmation' => 'NewPassword123',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertTrue(Hash::check('NewPassword123', $user->refresh()->password));
    }

    public function test_correct_password_must_be_provided_to_update_password(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'wrong-password',
                'password' => 'NewPassword123',
                'password_confirmation' => 'NewPassword123',
            ]);

        $response
            ->assertSessionHasErrors('current_password')
            ->assertRedirect('/profile');
    }

    public function test_updating_password_revokes_other_sessions(): void
    {
        $this->app['config']->set('session.driver', 'database');

        $user = User::factory()->create();

        $sessionCookie = $this->actingAs($user)
            ->get('/profile')
            ->getCookie(config('session.cookie'));

        DB::table('sessions')->insert([
            'id' => 'other-device',
            'user_id' => $user->id,
            'ip_address' => '10.0.0.2',
            'user_agent' => 'Firefox',
            'payload' => 'payload',
            'last_activity' => now()->timestamp,
        ]);

        $this->withCookie(config('session.cookie'), $sessionCookie->getValue())
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'password',
                'password' => 'NewPassword123',
                'password_confirmation' => 'NewPassword123',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertDatabaseMissing('sessions', ['id' => 'other-device']);
        $this->assertSame(1, DB::table('sessions')->where('user_id', $user->id)->count());
    }
}
