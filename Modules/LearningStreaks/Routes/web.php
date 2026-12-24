<?php
use Illuminate\Support\Facades\Route;
use Modules\LearningStreaks\Http\Controllers\LearningStreakController;
Route::middleware('auth')->group(function () {
    Route::post('/learning-streaks/record', [LearningStreakController::class, 'record'])->middleware('throttle:30,1')->name('learning-streaks.record');
    Route::get('/my-learning-streaks', [LearningStreakController::class, 'history'])->name('learning-streaks.history');
});
