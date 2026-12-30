<?php

use App\Http\Controllers\LearningResourceEvidenceCredibilityVerificationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-evidence-credibility-verification-reviews')
    ->name('learning-resource-evidence-credibility-verification-reviews.')
    ->group(function () {
        Route::get('/', [LearningResourceEvidenceCredibilityVerificationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceEvidenceCredibilityVerificationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceEvidenceCredibilityVerificationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceEvidenceCredibilityVerificationReviewController::class, 'show'])->name('show');
    });
