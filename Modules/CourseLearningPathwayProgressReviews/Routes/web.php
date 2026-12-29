<?php

use App\Http\Controllers\CourseLearningPathwayProgressReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-pathway-progress-reviews')
    ->name('sv.p763.')
    ->group(function () {
        Route::get('/', [CourseLearningPathwayProgressReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningPathwayProgressReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningPathwayProgressReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLearningPathwayProgressReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLearningPathwayProgressReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningPathwayProgressReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningPathwayProgressReviewsController::class, 'destroy'])->name('destroy');
    });
