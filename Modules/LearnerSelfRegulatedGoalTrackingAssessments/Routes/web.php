<?php

use App\Http\Controllers\LearnerSelfRegulatedGoalTrackingAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-self-regulated-goal-tracking-assessments')
    ->name('learner-self-regulated-goal-tracking-assessments.')
    ->group(function () {
        Route::get('/', [LearnerSelfRegulatedGoalTrackingAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerSelfRegulatedGoalTrackingAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerSelfRegulatedGoalTrackingAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerSelfRegulatedGoalTrackingAssessmentController::class, 'show'])->name('show');
    });
