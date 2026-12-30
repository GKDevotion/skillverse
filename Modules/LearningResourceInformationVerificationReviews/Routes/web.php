<?php

use App\Http\Controllers\LearningResourceInformationVerificationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-information-verification-reviews')
    ->name('learning-resource-information-verification-reviews.')
    ->group(function () {
        Route::get('/', [LearningResourceInformationVerificationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceInformationVerificationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceInformationVerificationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceInformationVerificationReviewController::class, 'show'])->name('show');
    });
