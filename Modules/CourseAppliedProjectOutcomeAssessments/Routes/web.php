<?php

use App\Http\Controllers\CourseAppliedProjectOutcomeAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-applied-project-outcome-assessments')
    ->name('course-applied-project-outcome-assessments.')
    ->group(function () {
        Route::get('/', [CourseAppliedProjectOutcomeAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseAppliedProjectOutcomeAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseAppliedProjectOutcomeAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseAppliedProjectOutcomeAssessmentController::class, 'show'])->name('show');
    });
