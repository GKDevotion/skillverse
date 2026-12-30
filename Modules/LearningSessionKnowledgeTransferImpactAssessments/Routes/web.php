<?php

use App\Http\Controllers\LearningSessionKnowledgeTransferImpactAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-session-knowledge-transfer-impact-assessments')->name('learning-session-knowledge-transfer-impact-assessments.')->group(function () {
    Route::get('/', [LearningSessionKnowledgeTransferImpactAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearningSessionKnowledgeTransferImpactAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearningSessionKnowledgeTransferImpactAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningSessionKnowledgeTransferImpactAssessmentsController::class, 'show'])->name('show');
});
