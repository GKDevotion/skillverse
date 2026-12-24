<?php
use Illuminate\Support\Facades\Route;
use Modules\LearningStreaks\Http\Controllers\WeeklyLearningSummaryController;
Route::middleware('auth')->get('/my-weekly-learning-summary', WeeklyLearningSummaryController::class)->name('learning-streaks.weekly');
