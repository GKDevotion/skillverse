<?php

use App\Http\Controllers\LearnerCourseReadinessReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-course-readiness-reviews')
    ->name('sv.p526.')
    ->group(function () {
        Route::get('/', [LearnerCourseReadinessReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerCourseReadinessReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerCourseReadinessReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerCourseReadinessReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerCourseReadinessReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerCourseReadinessReviewController::class, 'destroy'])->name('destroy');
    });
