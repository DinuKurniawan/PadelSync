<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    private const AUTHORIZE_URL = 'https://accounts.google.com/o/oauth2/v2/auth';

    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const USERINFO_URL = 'https://www.googleapis.com/oauth2/v3/userinfo';

    public function redirect(): RedirectResponse
    {
        $state = Str::random(40);

        session(['google_oauth_state' => $state]);

        return redirect()->away(self::AUTHORIZE_URL.'?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => config('services.google.redirect'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request): RedirectResponse
    {
        $state = session()->pull('google_oauth_state');

        if ($request->error || ! $state || ! hash_equals($state, (string) $request->state)) {
            return $this->failed('Login Google dibatalkan atau kedaluwarsa. Coba lagi.');
        }

        $token = Http::asForm()->post(self::TOKEN_URL, [
            'code' => $request->string('code')->value(),
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => config('services.google.redirect'),
            'grant_type' => 'authorization_code',
        ]);

        $profile = $token->successful()
            ? Http::withToken($token->json('access_token'))->get(self::USERINFO_URL)
            : null;

        if (! $profile?->successful() || $profile->json('email_verified') !== true) {
            return $this->failed('Akun Google tidak bisa diverifikasi. Coba lagi.');
        }

        $googleId = $profile->json('sub');

        $user = User::where('google_id', $googleId)->first()
            ?? User::firstOrNew(['email' => $profile->json('email')]);

        if ($user->exists && ! $user->is_active) {
            return $this->failed('Akun ini sedang dinonaktifkan.');
        }

        // Never move an account to a second Google identity.
        if ($user->google_id && $user->google_id !== $googleId) {
            return $this->failed('Email ini sudah tertaut ke akun Google lain.');
        }

        // Prevent pre-account takeover via unverified local accounts.
        if ($user->exists && ! $user->google_id && ! $user->hasVerifiedEmail()) {
            return $this->failed('Email ini belum terverifikasi. Masuk dengan kata sandi lalu verifikasi email terlebih dahulu.');
        }

        $user->google_id = $googleId;
        $user->name ??= $profile->json('name');
        $user->email_verified_at ??= now();
        $user->password ??= Str::random(40);
        $user->save();

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function failed(string $message): RedirectResponse
    {
        return to_route('login')->with('error', $message);
    }
}
