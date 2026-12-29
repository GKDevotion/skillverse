<?php

use App\Http\Controllers\LearningSessionKnowledgeRetentionAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-knowledge-retention-assessments')
    ->name('sv.p775.')
    ->group(function () {
        Route::get('/', [LearningSessionKnowledgeRetentionAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionKnowledgeRetentionAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionKnowledgeRetentionAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionKnowledgeRetentionAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningSessionKnowledgeRetentionAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionKnowledgeRetentionAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionKnowledgeRetentionAssessmentsController::class, 'destroy'])->name('destroy');
    });
