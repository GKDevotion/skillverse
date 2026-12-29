<?php

use App\Http\Controllers\LearnerKnowledgeApplicationAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-application-assessments')
    ->name('sv.p579.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeApplicationAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeApplicationAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeApplicationAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerKnowledgeApplicationAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeApplicationAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeApplicationAssessmentController::class, 'destroy'])->name('destroy');
    });
