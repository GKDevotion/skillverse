<?php

use App\Http\Controllers\LearnerIndependentLearningAdaptabilityAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-independent-learning-adaptability-assessments')->name('learner-independent-learning-adaptability-assessments.')->group(function () {
    Route::get('/', [LearnerIndependentLearningAdaptabilityAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerIndependentLearningAdaptabilityAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerIndependentLearningAdaptabilityAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerIndependentLearningAdaptabilityAssessmentsController::class, 'show'])->name('show');
});
