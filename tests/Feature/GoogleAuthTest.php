<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private const PROFILE = [
        'sub' => 'google-123',
        'email' => 'budi@gmail.com',
        'email_verified' => true,
        'name' => 'Budi',
    ];

    private function fakeGoogle(array $profile = self::PROFILE): void
    {
        Http::fake([
            'oauth2.googleapis.com/token' => Http::response(['access_token' => 'token']),
            'www.googleapis.com/oauth2/v3/userinfo' => Http::response($profile),
        ]);
    }

    public function test_redirect_sends_user_to_google_with_state(): void
    {
        $response = $this->get('/auth/google');

        $response->assertRedirectContains('https://accounts.google.com/o/oauth2/v2/auth');
        $this->assertNotNull(session('google_oauth_state'));
    }

    public function test_callback_logs_in_new_user(): void
    {
        $this->fakeGoogle();

        $response = $this->withSession(['google_oauth_state' => 'state-ok'])
            ->get('/auth/google/callback?state=state-ok&code=abc');

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@gmail.com',
            'google_id' => 'google-123',
        ]);
    }

    public function test_callback_links_existing_account_by_email(): void
    {
        $user = User::factory()->create(['email' => 'budi@gmail.com']);
        $this->fakeGoogle();

        $this->withSession(['google_oauth_state' => 'state-ok'])
            ->get('/auth/google/callback?state=state-ok&code=abc');

        $this->assertAuthenticatedAs($user);
        $this->assertSame('google-123', $user->fresh()->google_id);
    }

    public function test_callback_rejects_wrong_state(): void
    {
        $this->fakeGoogle();

        $response = $this->withSession(['google_oauth_state' => 'state-ok'])
            ->get('/auth/google/callback?state=wrong&code=abc');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_callback_rejects_unverified_email(): void
    {
        $this->fakeGoogle([...self::PROFILE, 'email_verified' => false]);

        $response = $this->withSession(['google_oauth_state' => 'state-ok'])
            ->get('/auth/google/callback?state=state-ok&code=abc');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'budi@gmail.com']);
    }

    public function test_callback_rejects_inactive_user(): void
    {
        User::factory()->create([
            'email' => 'budi@gmail.com',
            'google_id' => 'google-123',
            'is_active' => false,
        ]);
        $this->fakeGoogle();

        $response = $this->withSession(['google_oauth_state' => 'state-ok'])
            ->get('/auth/google/callback?state=state-ok&code=abc');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_callback_rejects_unverified_existing_local_account(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'budi@gmail.com']);
        $this->fakeGoogle();

        $response = $this->withSession(['google_oauth_state' => 'state-ok'])
            ->get('/auth/google/callback?state=state-ok&code=abc');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
        $this->assertNull($user->fresh()->google_id);
    }
}
