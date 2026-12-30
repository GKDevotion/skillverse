<?php

use App\Http\Controllers\CourseLearningOutcomeAppliedPerformanceAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-learning-outcome-applied-performance-assessments')->name('course-learning-outcome-applied-performance-assessments.')->group(function () {
    Route::get('/', [CourseLearningOutcomeAppliedPerformanceAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [CourseLearningOutcomeAppliedPerformanceAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [CourseLearningOutcomeAppliedPerformanceAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseLearningOutcomeAppliedPerformanceAssessmentsController::class, 'show'])->name('show');
});
