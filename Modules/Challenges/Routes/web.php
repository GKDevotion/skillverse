<?php

use Illuminate\Support\Facades\Route;
use Modules\Challenges\Http\Controllers\DailyChallengeController;

Route::middleware('auth')->group(function () {
    Route::get('/daily-challenges', [DailyChallengeController::class, 'index'])->name('challenges.index');
    Route::post('/daily-challenges/{challenge}/complete', [DailyChallengeController::class, 'complete'])->name('challenges.complete');
});
