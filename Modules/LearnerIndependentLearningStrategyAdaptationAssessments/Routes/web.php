<?php

use App\Http\Controllers\LearnerIndependentLearningStrategyAdaptationAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-independent-learning-strategy-adaptation-assessments')->name('learner-independent-learning-strategy-adaptation-assessments.')->group(function () {
    Route::get('/', [LearnerIndependentLearningStrategyAdaptationAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerIndependentLearningStrategyAdaptationAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerIndependentLearningStrategyAdaptationAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerIndependentLearningStrategyAdaptationAssessmentsController::class, 'show'])->name('show');
});
