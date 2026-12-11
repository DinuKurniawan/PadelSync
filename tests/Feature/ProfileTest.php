<?php

namespace Tests\Feature;

use App\Enums\DominantHand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        DB::table('sessions')->insert([
            'id' => 'profile-session',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0',
            'payload' => 'payload',
            'last_activity' => now()->timestamp,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Profile/Edit')
            ->has('sessions', 1)
            ->where('sessions.0.device', 'Chrome · Windows'));
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_whatsapp_number_and_dominant_hand_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => '+62 812 3456 7890',
                'dominant_hand' => 'left',
            ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('+62 812 3456 7890', $user->phone);
        $this->assertSame(DominantHand::LeftHand, $user->dominant_hand);
    }

    public function test_profile_photo_can_be_uploaded(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'photo' => UploadedFile::fake()->image('avatar.jpg'),
            ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->photo_path);
        Storage::disk('public')->assertExists($user->photo_path);
    }

    public function test_user_can_log_out_another_device(): void
    {
        $user = User::factory()->create();

        DB::table('sessions')->insert([
            'id' => 'other-device',
            'user_id' => $user->id,
            'ip_address' => '10.0.0.2',
            'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0) Safari/605.1',
            'payload' => 'payload',
            'last_activity' => now()->subHour()->timestamp,
        ]);

        $response = $this
            ->actingAs($user)
            ->delete('/profile/sessions/other-device');

        $response->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseMissing('sessions', ['id' => 'other-device']);
    }

    public function test_user_cannot_log_out_someone_elses_device(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        DB::table('sessions')->insert([
            'id' => 'foreign-device',
            'user_id' => $other->id,
            'ip_address' => '10.0.0.3',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0) Firefox/121.0',
            'payload' => 'payload',
            'last_activity' => now()->timestamp,
        ]);

        $this
            ->actingAs($user)
            ->delete('/profile/sessions/foreign-device');

        $this->assertDatabaseHas('sessions', ['id' => 'foreign-device']);
    }

    public function test_user_can_log_out_all_other_devices(): void
    {
        $this->app['config']->set('session.driver', 'database');

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/profile');
        $sessionCookie = $response->getCookie(config('session.cookie'));

        DB::table('sessions')->insert([
            'id' => 'other-device',
            'user_id' => $user->id,
            'ip_address' => '10.0.0.2',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0) Firefox/121.0',
            'payload' => 'payload',
            'last_activity' => now()->subHour()->timestamp,
        ]);

        $response = $this
            ->withCookie(config('session.cookie'), $sessionCookie->getValue())
            ->delete('/profile/sessions');

        $response->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseMissing('sessions', ['id' => 'other-device']);
        $this->assertSame(1, DB::table('sessions')->where('user_id', $user->id)->count());
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrors('password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
