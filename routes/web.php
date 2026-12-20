<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DecisionController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\MenuTemplateController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\AiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('foods', FoodController::class)->except('show');

    Route::get('/decide', [DecisionController::class, 'form'])->name('decision.form');
    Route::post('/decide', [DecisionController::class, 'search'])->name('decision.search');
    Route::get('/decide/random', [DecisionController::class, 'random'])->name('decision.random');
    Route::get('/decide/random/result', [DecisionController::class, 'randomResult'])->name('decision.random.result');
    Route::post('/decide/{decision}/choose', [DecisionController::class, 'choose'])->name('decision.choose');

    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');

    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{food}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    Route::get('/ratings/create/{decision}', [RatingController::class, 'create'])->name('ratings.create');
    Route::post('/ratings', [RatingController::class, 'store'])->name('ratings.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/foods/templates', [MenuTemplateController::class, 'index'])->name('foods.templates');
    Route::post('/foods/templates', [MenuTemplateController::class, 'store'])->name('foods.templates.store');

    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');

    Route::get('/ai', [AiController::class, 'index'])->name('ai.index');
    Route::post('/ai', [AiController::class, 'ask'])->middleware('throttle:6,1')->name('ai.ask');
    Route::post('/ai/choose/{food}', [AiController::class, 'choose'])->name('ai.choose');

});

require __DIR__.'/auth.php';