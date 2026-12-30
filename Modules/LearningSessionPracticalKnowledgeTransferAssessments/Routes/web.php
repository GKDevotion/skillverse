<?php

use App\Http\Controllers\LearningSessionPracticalKnowledgeTransferAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('learning-session-practical-knowledge-transfer-assessments')->name('learning-session-practical-knowledge-transfer-assessments.')->group(function () {
    Route::get('/', [LearningSessionPracticalKnowledgeTransferAssessmentsController::class,'index'])->name('index');
    Route::get('/create', [LearningSessionPracticalKnowledgeTransferAssessmentsController::class,'create'])->name('create');
    Route::post('/', [LearningSessionPracticalKnowledgeTransferAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}', [LearningSessionPracticalKnowledgeTransferAssessmentsController::class,'show'])->name('show');
});
