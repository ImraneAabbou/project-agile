<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;

class SocialiteController extends Controller
{
    public function callback(string $provider): RedirectResponse
    {
        $providedUser = Socialite::driver($provider)->user();
        $user = User::where('email', $providedUser->getEmail())->first();

        if (!$user) {
            $user = User::create([
                'fullname' => $providedUser->getName() ?? $providedUser->getNickname(),
                'username' => Str::slug($providedUser->getNickname() ?? $providedUser->getName()) ?: 'member-' . Str::random(6),
                'email' => $providedUser->getEmail(),
                'avatar' => $providedUser->getAvatar(),
            ]);
        }

        Auth::login($user);

        return to_route('profile.index');
    }

    public function redirect(string $provider): Response
    {
        return Inertia::location(Socialite::driver($provider)->redirect());
    }
}
