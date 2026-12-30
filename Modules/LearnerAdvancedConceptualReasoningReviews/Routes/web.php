<?php

use App\Http\Controllers\LearnerAdvancedConceptualReasoningReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-advanced-conceptual-reasoning-reviews')
    ->name('learner-advanced-conceptual-reasoning-reviews.')
    ->group(function () {
        Route::get('/', [LearnerAdvancedConceptualReasoningReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerAdvancedConceptualReasoningReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerAdvancedConceptualReasoningReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerAdvancedConceptualReasoningReviewController::class, 'show'])->name('show');
    });
