<?php

use App\Http\Controllers\LearnerCollaborativeInnovationContributionAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-collaborative-innovation-contribution-assessments')
    ->name('learner-collaborative-innovation-contribution-assessments.')
    ->group(function () {
        Route::get('/', [LearnerCollaborativeInnovationContributionAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerCollaborativeInnovationContributionAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerCollaborativeInnovationContributionAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerCollaborativeInnovationContributionAssessmentController::class, 'show'])->name('show');
    });
