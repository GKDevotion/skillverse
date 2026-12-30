<?php

use App\Http\Controllers\LearnerPersonalizedStudyAdjustmentOutcomeAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-personalized-study-adjustment-outcome-assessments')
    ->name('learner-personalized-study-adjustment-outcome-assessments.')
    ->group(function () {
        Route::get('/', [LearnerPersonalizedStudyAdjustmentOutcomeAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPersonalizedStudyAdjustmentOutcomeAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerPersonalizedStudyAdjustmentOutcomeAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPersonalizedStudyAdjustmentOutcomeAssessmentController::class, 'show'])->name('show');
    });
