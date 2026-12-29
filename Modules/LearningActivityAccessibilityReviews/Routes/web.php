<?php

use App\Http\Controllers\LearningActivityAccessibilityReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-accessibility-reviews')
    ->name('sv.p652.')
    ->group(function () {
        Route::get('/', [LearningActivityAccessibilityReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityAccessibilityReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityAccessibilityReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningActivityAccessibilityReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityAccessibilityReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityAccessibilityReviewsController::class, 'destroy'])->name('destroy');
    });
