<?php

use App\Http\Controllers\CourseAssessmentValidityReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-assessment-validity-reviews')
    ->name('sv.p647.')
    ->group(function () {
        Route::get('/', [CourseAssessmentValidityReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseAssessmentValidityReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseAssessmentValidityReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseAssessmentValidityReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseAssessmentValidityReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseAssessmentValidityReviewsController::class, 'destroy'])->name('destroy');
    });
