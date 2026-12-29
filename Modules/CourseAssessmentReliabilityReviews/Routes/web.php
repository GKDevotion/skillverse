<?php

use App\Http\Controllers\CourseAssessmentReliabilityReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-assessment-reliability-reviews')
    ->name('sv.p637.')
    ->group(function () {
        Route::get('/', [CourseAssessmentReliabilityReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseAssessmentReliabilityReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseAssessmentReliabilityReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseAssessmentReliabilityReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseAssessmentReliabilityReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseAssessmentReliabilityReviewsController::class, 'destroy'])->name('destroy');
    });
