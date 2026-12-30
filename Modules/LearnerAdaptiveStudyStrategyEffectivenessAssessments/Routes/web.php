<?php

use App\Http\Controllers\LearnerAdaptiveStudyStrategyEffectivenessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-adaptive-study-strategy-effectiveness-assessments')
    ->name('learner-adaptive-study-strategy-effectiveness-assessments.')
    ->group(function () {
        Route::get('/', [LearnerAdaptiveStudyStrategyEffectivenessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerAdaptiveStudyStrategyEffectivenessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerAdaptiveStudyStrategyEffectivenessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerAdaptiveStudyStrategyEffectivenessAssessmentController::class, 'show'])->name('show');
    });
