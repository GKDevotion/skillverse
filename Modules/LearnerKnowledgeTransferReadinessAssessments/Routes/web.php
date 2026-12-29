<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerKnowledgeTransferReadinessAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learner-knowledge-transfer-readiness-assessments')->name('sv.p711.')->group(function () {
    Route::get('/', [LearnerKnowledgeTransferReadinessAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerKnowledgeTransferReadinessAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerKnowledgeTransferReadinessAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerKnowledgeTransferReadinessAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerKnowledgeTransferReadinessAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgeTransferReadinessAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgeTransferReadinessAssessmentsController::class, 'destroy'])->name('destroy');
});
