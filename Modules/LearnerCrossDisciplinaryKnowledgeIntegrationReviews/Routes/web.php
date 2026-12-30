<?php

use App\Http\Controllers\LearnerCrossDisciplinaryKnowledgeIntegrationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-cross-disciplinary-knowledge-integration-reviews')->name('learner-cross-disciplinary-knowledge-integration-reviews.')->group(function () {
    Route::get('/', [LearnerCrossDisciplinaryKnowledgeIntegrationReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerCrossDisciplinaryKnowledgeIntegrationReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerCrossDisciplinaryKnowledgeIntegrationReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerCrossDisciplinaryKnowledgeIntegrationReviewsController::class, 'show'])->name('show');
});
