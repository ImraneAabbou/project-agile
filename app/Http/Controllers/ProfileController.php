<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\RegisterationRequest;
use App\Http\Requests\Profile\DeleteAccountRequest;
use App\Http\Requests\Profile\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    public function store(RegisterationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $base = Str::slug(strtok($validated['fullname'], ' ')) ?: 'member';
        $username = $base;
        $i = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . $i++;
        }

        User::create([...$validated, 'username' => $username]);

        return to_route('login')->with('status', __('status.account-created'));
    }

    public function edit(Authenticatable $user): Response
    {
        return Inertia::render('Profile/Edit', [
            'auth' => ['user' => ['hasPassword' => !!$user->password]],
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        if (array_key_exists('avatar', $validated) && !is_null($validated['avatar'])) {
            $validated['avatar'] = basename($validated['avatar']->store('users', 'images'));
        }
        $user->update(array_filter($validated));
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
            $user->save();
        }
        return back();
    }

    public function destroy(DeleteAccountRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->username = 'deleted-' . Str::uuid();
        $user->fullname = $user->username;
        $user->email = $user->username . '@stackmente.com';
        $user->password = null;
        $user->email_verified_at = null;
        $user->avatar = '';
        $user->providers = [];
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Redirect::to('/');
    }

    public function show(User $user): Response
    {
        return Inertia::render('Profile/Show', ['user' => $this->sprint1User($user)]);
    }

    private function sprint1User(User $user): array
    {
        return [
            ...$user->toArray(),
            'hasPassword' => !!$user->password,
            'providers' => $user->providers ?? [],
            'stats' => [
                'xp' => [
                    'total' => 0,
                    'daily' => 0,
                    'weekly' => 0,
                    'monthly' => 0,
                    'yearly' => 0,
                    'percent_to_next_level' => 0,
                ],
                'login' => ['streak' => 0, 'max_streak' => 0, 'streak_started_at' => null],
                'level' => 1,
                'timespent' => 0,
                'last_interaction' => null,
                'rank' => ['total' => 0],
            ],
            'posts' => [],
            'missions' => [],
            'totalReceivedUpVotes' => 0,
            'totalReceivedDownVotes' => 0,
            'totalReceivedViews' => 0,
            'answers_count' => 0,
            'can_ban' => false,
        ];
    }
}
