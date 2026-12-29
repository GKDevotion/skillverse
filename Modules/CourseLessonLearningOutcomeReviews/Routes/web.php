<?php

use App\Http\Controllers\CourseLessonLearningOutcomeReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-lesson-learning-outcome-reviews')
    ->name('sv.p693.')
    ->group(function () {
        Route::get('/', [CourseLessonLearningOutcomeReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseLessonLearningOutcomeReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseLessonLearningOutcomeReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLessonLearningOutcomeReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLessonLearningOutcomeReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLessonLearningOutcomeReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLessonLearningOutcomeReviewController::class, 'destroy'])->name('destroy');
    });
