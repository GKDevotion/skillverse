<?php

use App\Http\Controllers\CourseLearningOutcomeAppliedPerformanceAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-outcome-applied-performance-assessments')
    ->name('course-learning-outcome-applied-performance-assessments.')
    ->group(function () {
        Route::get('/', [CourseLearningOutcomeAppliedPerformanceAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningOutcomeAppliedPerformanceAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningOutcomeAppliedPerformanceAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLearningOutcomeAppliedPerformanceAssessmentController::class, 'show'])->name('show');
    });
