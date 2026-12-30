<?php

use App\Http\Controllers\LearnerCollaborativeCaseStudyContributionAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-collaborative-case-study-contribution-assessments')
    ->name('learner-collaborative-case-study-contribution-assessments.')
    ->group(function () {
        Route::get('/', [LearnerCollaborativeCaseStudyContributionAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerCollaborativeCaseStudyContributionAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerCollaborativeCaseStudyContributionAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerCollaborativeCaseStudyContributionAssessmentController::class, 'show'])->name('show');
    });
