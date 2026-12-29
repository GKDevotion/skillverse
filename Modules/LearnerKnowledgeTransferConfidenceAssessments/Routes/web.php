<?php

use App\Http\Controllers\LearnerKnowledgeTransferConfidenceAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-transfer-confidence-assessments')
    ->name('sv.p686.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeTransferConfidenceAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeTransferConfidenceAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeTransferConfidenceAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerKnowledgeTransferConfidenceAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerKnowledgeTransferConfidenceAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeTransferConfidenceAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeTransferConfidenceAssessmentController::class, 'destroy'])->name('destroy');
    });
