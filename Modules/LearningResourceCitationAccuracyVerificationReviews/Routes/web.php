<?php

use App\Http\Controllers\LearningResourceCitationAccuracyVerificationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-citation-accuracy-verification-reviews')
    ->name('learning-resource-citation-accuracy-verification-reviews.')
    ->group(function () {
        Route::get('/', [LearningResourceCitationAccuracyVerificationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceCitationAccuracyVerificationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceCitationAccuracyVerificationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceCitationAccuracyVerificationReviewController::class, 'show'])->name('show');
    });
