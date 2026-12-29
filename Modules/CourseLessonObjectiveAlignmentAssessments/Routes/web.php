<?php

use App\Http\Controllers\CourseLessonObjectiveAlignmentAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-lesson-objective-alignment-assessments')
    ->name('sv.p673.')
    ->group(function () {
        Route::get('/', [CourseLessonObjectiveAlignmentAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseLessonObjectiveAlignmentAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseLessonObjectiveAlignmentAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLessonObjectiveAlignmentAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLessonObjectiveAlignmentAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLessonObjectiveAlignmentAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLessonObjectiveAlignmentAssessmentController::class, 'destroy'])->name('destroy');
    });
