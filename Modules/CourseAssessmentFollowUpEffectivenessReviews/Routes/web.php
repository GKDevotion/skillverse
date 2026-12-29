<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseAssessmentFollowUpEffectivenessReviewsController;

Route::middleware(['web', 'auth'])->prefix('course-assessment-follow-up-effectiveness-reviews')->name('sv.p717.')->group(function () {
    Route::get('/', [CourseAssessmentFollowUpEffectivenessReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseAssessmentFollowUpEffectivenessReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseAssessmentFollowUpEffectivenessReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseAssessmentFollowUpEffectivenessReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseAssessmentFollowUpEffectivenessReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseAssessmentFollowUpEffectivenessReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseAssessmentFollowUpEffectivenessReviewsController::class, 'destroy'])->name('destroy');
});
