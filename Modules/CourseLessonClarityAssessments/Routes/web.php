<?php

use App\Http\Controllers\CourseLessonClarityAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-lesson-clarity-assessments')
    ->name('sv.p583.')
    ->group(function () {
        Route::get('/', [CourseLessonClarityAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseLessonClarityAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseLessonClarityAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseLessonClarityAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLessonClarityAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLessonClarityAssessmentController::class, 'destroy'])->name('destroy');
    });
