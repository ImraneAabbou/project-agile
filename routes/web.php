<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function () {
    Route::inertia('/profile', 'Profile/Index')->name('profile.index');
    Route::inertia('/profile/delete', 'Profile/Delete')->name('profile.delete');
    Route::inertia('/profile/settings', 'Profile/Edit')->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::inertia('/', 'Index', [
    'hero_stats' => [
        'questions_count' => 0,
        'articles_count' => 0,
        'subjects_count' => 0,
    ],
]);
Route::get('/profile/{user:username}', [ProfileController::class, 'show'])->name('profile.show');

Route::redirect('/feed', '/')->name('feed');

require __DIR__ . '/auth.php';
require __DIR__ . '/lang.php';
