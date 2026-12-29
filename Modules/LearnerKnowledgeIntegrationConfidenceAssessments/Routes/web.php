<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerKnowledgeIntegrationConfidenceAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learner-knowledge-integration-confidence-assessments')->name('sv.p701.')->group(function () {
    Route::get('/', [LearnerKnowledgeIntegrationConfidenceAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerKnowledgeIntegrationConfidenceAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerKnowledgeIntegrationConfidenceAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerKnowledgeIntegrationConfidenceAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerKnowledgeIntegrationConfidenceAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgeIntegrationConfidenceAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgeIntegrationConfidenceAssessmentsController::class, 'destroy'])->name('destroy');
});
