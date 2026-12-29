<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerKnowledgeRecallConsistencyAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learner-knowledge-recall-consistency-assessments')->name('sv.p716.')->group(function () {
    Route::get('/', [LearnerKnowledgeRecallConsistencyAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerKnowledgeRecallConsistencyAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerKnowledgeRecallConsistencyAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerKnowledgeRecallConsistencyAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerKnowledgeRecallConsistencyAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerKnowledgeRecallConsistencyAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerKnowledgeRecallConsistencyAssessmentsController::class, 'destroy'])->name('destroy');
});
