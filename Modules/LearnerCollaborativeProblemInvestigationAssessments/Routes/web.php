<?php

use App\Http\Controllers\LearnerCollaborativeProblemInvestigationAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-collaborative-problem-investigation-assessments')
    ->name('learner-collaborative-problem-investigation-assessments.')
    ->group(function () {
        Route::get('/', [LearnerCollaborativeProblemInvestigationAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerCollaborativeProblemInvestigationAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerCollaborativeProblemInvestigationAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerCollaborativeProblemInvestigationAssessmentController::class, 'show'])->name('show');
    });
