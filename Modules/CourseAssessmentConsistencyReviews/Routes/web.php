<?php

use App\Http\Controllers\CourseAssessmentConsistencyReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-assessment-consistency-reviews')
    ->name('sv.p657.')
    ->group(function () {
        Route::get('/', [CourseAssessmentConsistencyReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseAssessmentConsistencyReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseAssessmentConsistencyReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseAssessmentConsistencyReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseAssessmentConsistencyReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseAssessmentConsistencyReviewsController::class, 'destroy'])->name('destroy');
    });
