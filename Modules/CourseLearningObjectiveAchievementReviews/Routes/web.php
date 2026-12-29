<?php

use App\Http\Controllers\CourseLearningObjectiveAchievementReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-objective-achievement-reviews')
    ->name('sv.p747.')
    ->group(function () {
        Route::get('/', [CourseLearningObjectiveAchievementReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningObjectiveAchievementReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningObjectiveAchievementReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLearningObjectiveAchievementReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLearningObjectiveAchievementReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningObjectiveAchievementReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningObjectiveAchievementReviewsController::class, 'destroy'])->name('destroy');
    });
