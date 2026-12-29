<?php

use App\Http\Controllers\LearnerAdvancedConceptIntegrationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-advanced-concept-integration-reviews')->name('learner-advanced-concept-integration-reviews.')->group(function () {
    Route::get('/', [LearnerAdvancedConceptIntegrationReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerAdvancedConceptIntegrationReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerAdvancedConceptIntegrationReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerAdvancedConceptIntegrationReviewsController::class, 'show'])->name('show');
});
