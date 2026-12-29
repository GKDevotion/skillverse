<?php

use App\Http\Controllers\CourseLearningOutcomeAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-outcome-assessments')
    ->name('sv.p527.')
    ->group(function () {
        Route::get('/', [CourseLearningOutcomeAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningOutcomeAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningOutcomeAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseLearningOutcomeAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningOutcomeAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningOutcomeAssessmentController::class, 'destroy'])->name('destroy');
    });
