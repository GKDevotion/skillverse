<?php

use App\Http\Controllers\LearningSessionAppliedKnowledgeRetentionAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-session-applied-knowledge-retention-assessments')->name('learning-session-applied-knowledge-retention-assessments.')->group(function () {
    Route::get('/', [LearningSessionAppliedKnowledgeRetentionAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearningSessionAppliedKnowledgeRetentionAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearningSessionAppliedKnowledgeRetentionAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningSessionAppliedKnowledgeRetentionAssessmentsController::class, 'show'])->name('show');
});
