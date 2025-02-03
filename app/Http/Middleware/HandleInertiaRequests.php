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
                'user' => fn() => $request->user(),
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
}
