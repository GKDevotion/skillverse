<?php

use App\Http\Controllers\LearningSessionKnowledgeApplicationEffectivenessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-session-knowledge-application-effectiveness-reviews')->name('learning-session-knowledge-application-effectiveness-reviews.')->group(function () {
    Route::get('/', [LearningSessionKnowledgeApplicationEffectivenessReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningSessionKnowledgeApplicationEffectivenessReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningSessionKnowledgeApplicationEffectivenessReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningSessionKnowledgeApplicationEffectivenessReviewsController::class, 'show'])->name('show');
});
