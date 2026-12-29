<?php

use App\Http\Controllers\CourseAssessmentFeedbackQualityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-assessment-feedback-quality-reviews')
    ->name('sv.p667.')
    ->group(function () {
        Route::get('/', [CourseAssessmentFeedbackQualityReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseAssessmentFeedbackQualityReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseAssessmentFeedbackQualityReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseAssessmentFeedbackQualityReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseAssessmentFeedbackQualityReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseAssessmentFeedbackQualityReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseAssessmentFeedbackQualityReviewController::class, 'destroy'])->name('destroy');
    });
