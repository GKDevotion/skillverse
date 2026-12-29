<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseAssessmentFeedbackActionReviewsController;

Route::middleware(['web', 'auth'])->prefix('course-assessment-feedback-action-reviews')->name('sv.p697.')->group(function () {
    Route::get('/', [CourseAssessmentFeedbackActionReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseAssessmentFeedbackActionReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseAssessmentFeedbackActionReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseAssessmentFeedbackActionReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseAssessmentFeedbackActionReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseAssessmentFeedbackActionReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseAssessmentFeedbackActionReviewsController::class, 'destroy'])->name('destroy');
});
