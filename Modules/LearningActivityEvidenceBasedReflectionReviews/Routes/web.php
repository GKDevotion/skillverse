<?php

use App\Http\Controllers\LearningActivityEvidenceBasedReflectionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-evidence-based-reflection-reviews')
    ->name('learning-activity-evidence-based-reflection-reviews.')
    ->group(function () {
        Route::get('/', [LearningActivityEvidenceBasedReflectionReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityEvidenceBasedReflectionReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityEvidenceBasedReflectionReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityEvidenceBasedReflectionReviewController::class, 'show'])->name('show');
    });
