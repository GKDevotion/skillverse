<?php

use App\Http\Controllers\CourseAssessmentAlignmentReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-assessment-alignment-reviews')
    ->name('sv.p600.')
    ->group(function () {
        Route::get('/', [CourseAssessmentAlignmentReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseAssessmentAlignmentReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseAssessmentAlignmentReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseAssessmentAlignmentReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseAssessmentAlignmentReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseAssessmentAlignmentReviewController::class, 'destroy'])->name('destroy');
    });
