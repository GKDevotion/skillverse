<?php

use App\Http\Controllers\LearnerCollaborativeProblemInvestigationAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-collaborative-problem-investigation-assessments')->name('learner-collaborative-problem-investigation-assessments.')->group(function () {
    Route::get('/', [LearnerCollaborativeProblemInvestigationAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerCollaborativeProblemInvestigationAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerCollaborativeProblemInvestigationAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerCollaborativeProblemInvestigationAssessmentsController::class, 'show'])->name('show');
});
