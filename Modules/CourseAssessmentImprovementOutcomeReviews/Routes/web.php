<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseAssessmentImprovementOutcomeReviewsController;

Route::middleware(['web', 'auth'])->prefix('course-assessment-improvement-outcome-reviews')->name('sv.p707.')->group(function () {
    Route::get('/', [CourseAssessmentImprovementOutcomeReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseAssessmentImprovementOutcomeReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseAssessmentImprovementOutcomeReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseAssessmentImprovementOutcomeReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseAssessmentImprovementOutcomeReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseAssessmentImprovementOutcomeReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseAssessmentImprovementOutcomeReviewsController::class, 'destroy'])->name('destroy');
});
