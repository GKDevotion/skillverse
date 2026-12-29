<?php

use App\Http\Controllers\LearnerKnowledgeRetentionAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-retention-assessments')
    ->name('sv.p594.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeRetentionAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeRetentionAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeRetentionAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerKnowledgeRetentionAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeRetentionAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeRetentionAssessmentController::class, 'destroy'])->name('destroy');
    });
