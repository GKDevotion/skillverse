<?php

use App\Http\Controllers\CourseAssessmentReadinessReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-assessment-readiness-reviews')
    ->name('sv.p520.')
    ->group(function () {
        Route::get('/', [CourseAssessmentReadinessReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseAssessmentReadinessReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseAssessmentReadinessReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseAssessmentReadinessReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseAssessmentReadinessReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseAssessmentReadinessReviewController::class, 'destroy'])->name('destroy');
    });
