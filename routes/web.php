<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\DiscoverController;
use App\Http\Controllers\MealController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::redirect('/', 'login');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/discover', [DiscoverController::class, 'index'])->name('discover');
    Route::get('/discover/random', [DiscoverController::class, 'random'])->middleware('throttle:60,1')->name('discover.random');
    Route::get('/discover/search', [DiscoverController::class, 'search'])->middleware('throttle:60,1')->name('discover.search');
    Route::post('/discover/save', [DiscoverController::class, 'save'])->name('discover.save');
    Route::resource('meals', MealController::class);
    Route::post('/meals/{meal}/ratings', [RatingController::class, 'store'])->name('ratings.store');
    Route::delete('/ratings/{rating}', [RatingController::class, 'destroy'])->name('ratings.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', EnsureUserIsAdmin::class])
    ->prefix('admin')
    ->controller(\App\Http\Controllers\AdminController::class)
    ->group(function () {
        Route::get('/', 'index')->name('admin');
        Route::post('/moods', 'storeMood')->name('admin.moods.store');
        Route::put('/moods/{mood}', 'updateMood')->name('admin.moods.update');
        Route::delete('/moods/{mood}', 'destroyMood')->name('admin.moods.destroy');
        Route::delete('/users/{user}', 'destroyUser')->name('admin.users.destroy');
    });
