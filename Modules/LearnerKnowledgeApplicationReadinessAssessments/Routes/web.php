<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerKnowledgeApplicationReadinessAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learner-knowledge-application-readiness-assessments')->name('sv.p731.')->group(function () {
    Route::get('/', [LearnerKnowledgeApplicationReadinessAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerKnowledgeApplicationReadinessAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerKnowledgeApplicationReadinessAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerKnowledgeApplicationReadinessAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerKnowledgeApplicationReadinessAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgeApplicationReadinessAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgeApplicationReadinessAssessmentsController::class, 'destroy'])->name('destroy');
});
