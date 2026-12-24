<?php
use Illuminate\Support\Facades\Route;
use Modules\LearningStreaks\Http\Controllers\LearningStreakAdminController;
Route::middleware(['auth'])->prefix('admin')->group(function () { Route::get('/learning-activity-insights',[LearningStreakAdminController::class,'index'])->name('admin.learning-activity-insights'); });
