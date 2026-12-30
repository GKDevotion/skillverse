<?php

use App\Http\Controllers\LearningActivityReflectiveLearningOutcomeAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-activity-reflective-learning-outcome-assessments')->name('learning-activity-reflective-learning-outcome-assessments.')->group(function () {
    Route::get('/', [LearningActivityReflectiveLearningOutcomeAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearningActivityReflectiveLearningOutcomeAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearningActivityReflectiveLearningOutcomeAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningActivityReflectiveLearningOutcomeAssessmentsController::class, 'show'])->name('show');
});
