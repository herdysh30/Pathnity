<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class SocialiteController extends Controller
{
    private const ALLOWED_PROVIDERS = ['google', 'facebook'];

    public function redirect(string $provider)
    {
        abort_unless(in_array($provider, self::ALLOWED_PROVIDERS, true), 404);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        abort_unless(in_array($provider, self::ALLOWED_PROVIDERS, true), 404);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (Throwable) {
            return redirect('/login')->withErrors(['loginError' => 'OAuth authentication was cancelled or failed.']);
        }

        $email = $socialUser->getEmail();
        $fullName = trim((string) $socialUser->getName());
        $nameParts = explode(' ', $fullName, 2);
        $firstName = $nameParts[0] ?: 'User';
        $lastName = $nameParts[1] ?? '';

        $userFromDb = User::where('auth_provider', $provider)
            ->where('auth_provider_id', $socialUser->getId())
            ->first();

        if (!$userFromDb && $email) {
            $userFromDb = User::where('email', $email)->first();
            if ($userFromDb) {
                $userFromDb->update([
                    'auth_provider' => $provider,
                    'auth_provider_id' => $socialUser->getId(),
                    'avatar' => $userFromDb->avatar ?: $socialUser->getAvatar(),
                ]);
            }
        }

        $isNew = false;
        if (!$userFromDb) {
            $isNew = true;
            $userFromDb = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email ?: ($provider . '_' . $socialUser->getId() . '@oauth.local'),
                'auth_provider_id' => $socialUser->getId(),
                'auth_provider' => $provider,
                'avatar' => $socialUser->getAvatar(),
                'role' => 2,
            ]);
        }

        Auth::guard('web')->login($userFromDb);
        session()->regenerate();

        if ($isNew || !$userFromDb->phone_number || !$userFromDb->address) {
            return redirect()->route('user.showForm')->with('user', $userFromDb);
        }

        return redirect('/');
    }
}
