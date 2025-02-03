<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'Index', [
    'hero_stats' => [
        'questions_count' => 0,
        'articles_count' => 0,
        'subjects_count' => 0,
    ],
]);
