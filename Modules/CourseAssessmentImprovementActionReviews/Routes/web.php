<?php

use App\Http\Controllers\CourseAssessmentImprovementActionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-assessment-improvement-action-reviews')
    ->name('sv.p677.')
    ->group(function () {
        Route::get('/', [CourseAssessmentImprovementActionReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseAssessmentImprovementActionReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseAssessmentImprovementActionReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseAssessmentImprovementActionReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseAssessmentImprovementActionReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseAssessmentImprovementActionReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseAssessmentImprovementActionReviewController::class, 'destroy'])->name('destroy');
    });
