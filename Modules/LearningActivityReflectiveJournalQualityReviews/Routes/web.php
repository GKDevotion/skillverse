<?php

use App\Http\Controllers\LearningActivityReflectiveJournalQualityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-reflective-journal-quality-reviews')
    ->name('learning-activity-reflective-journal-quality-reviews.')
    ->group(function () {
        Route::get('/', [LearningActivityReflectiveJournalQualityReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityReflectiveJournalQualityReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityReflectiveJournalQualityReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityReflectiveJournalQualityReviewController::class, 'show'])->name('show');
    });
