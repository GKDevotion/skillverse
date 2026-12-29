<?php

use App\Http\Controllers\CourseAssessmentClarityEvaluationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-assessment-clarity-evaluations')
    ->name('sv.p587.')
    ->group(function () {
        Route::get('/', [CourseAssessmentClarityEvaluationController::class, 'index'])->name('index');
        Route::get('/create', [CourseAssessmentClarityEvaluationController::class, 'create'])->name('create');
        Route::post('/', [CourseAssessmentClarityEvaluationController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseAssessmentClarityEvaluationController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseAssessmentClarityEvaluationController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseAssessmentClarityEvaluationController::class, 'destroy'])->name('destroy');
    });
