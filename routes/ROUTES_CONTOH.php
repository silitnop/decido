<?php
// Tambahkan di routes/web.php (di bawah require __DIR__.'/auth.php' tetap dipertahankan)
use App\Http\Controllers\{DashboardController, FoodController, DecisionController, RatingController, FavoriteController, HistoryController};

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
});
