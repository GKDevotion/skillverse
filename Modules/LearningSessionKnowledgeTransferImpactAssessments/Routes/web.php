<?php

use App\Http\Controllers\LearningSessionKnowledgeTransferImpactAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-knowledge-transfer-impact-assessments')
    ->name('learning-session-knowledge-transfer-impact-assessments.')
    ->group(function () {
        Route::get('/', [LearningSessionKnowledgeTransferImpactAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionKnowledgeTransferImpactAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionKnowledgeTransferImpactAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionKnowledgeTransferImpactAssessmentController::class, 'show'])->name('show');
    });
