<?php

use App\Http\Controllers\CourseLessonOutcomeAlignmentAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-lesson-outcome-alignment-assessments')
    ->name('sv.p683.')
    ->group(function () {
        Route::get('/', [CourseLessonOutcomeAlignmentAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseLessonOutcomeAlignmentAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseLessonOutcomeAlignmentAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLessonOutcomeAlignmentAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLessonOutcomeAlignmentAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLessonOutcomeAlignmentAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLessonOutcomeAlignmentAssessmentController::class, 'destroy'])->name('destroy');
    });
