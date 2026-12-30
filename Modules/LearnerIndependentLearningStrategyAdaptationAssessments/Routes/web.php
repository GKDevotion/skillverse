<?php

use App\Http\Controllers\LearnerIndependentLearningStrategyAdaptationAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-independent-learning-strategy-adaptation-assessments')
    ->name('learner-independent-learning-strategy-adaptation-assessments.')
    ->group(function () {
        Route::get('/', [LearnerIndependentLearningStrategyAdaptationAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerIndependentLearningStrategyAdaptationAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerIndependentLearningStrategyAdaptationAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerIndependentLearningStrategyAdaptationAssessmentController::class, 'show'])->name('show');
    });
