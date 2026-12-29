<?php

use App\Http\Controllers\LearnerCollaborativeKnowledgeConstructionAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-collaborative-knowledge-construction-assessments')->name('learner-collaborative-knowledge-construction-assessments.')->group(function () {
    Route::get('/', [LearnerCollaborativeKnowledgeConstructionAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerCollaborativeKnowledgeConstructionAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerCollaborativeKnowledgeConstructionAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerCollaborativeKnowledgeConstructionAssessmentsController::class, 'show'])->name('show');
});
