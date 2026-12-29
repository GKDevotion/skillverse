<?php

use App\Http\Controllers\CourseResourceCompletenessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-resource-completeness-assessments')
    ->name('sv.p593.')
    ->group(function () {
        Route::get('/', [CourseResourceCompletenessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseResourceCompletenessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseResourceCompletenessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseResourceCompletenessAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseResourceCompletenessAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseResourceCompletenessAssessmentController::class, 'destroy'])->name('destroy');
    });
