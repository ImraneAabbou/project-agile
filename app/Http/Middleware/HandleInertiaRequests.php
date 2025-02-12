<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => fn() => $request->user() ? $this->sprint1User($request->user()) : null,
            ],
            'status' => Inertia::always(fn() => $request->session()->get('status')),
            'notifications' => fn() => ['items' => []],
            'results' => fn() => null,
            'tags_completions' => fn() => [],
            'notifications' => fn() => ['items' => []],
            'results' => fn() => null,
            'tags_completions' => fn() => [],
        ];
    }

    private function sprint1User(\App\Models\User $user): array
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
