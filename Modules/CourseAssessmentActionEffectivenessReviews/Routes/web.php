<?php

use App\Http\Controllers\CourseAssessmentActionEffectivenessReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-assessment-action-effectiveness-reviews')
    ->name('sv.p687.')
    ->group(function () {
        Route::get('/', [CourseAssessmentActionEffectivenessReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseAssessmentActionEffectivenessReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseAssessmentActionEffectivenessReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseAssessmentActionEffectivenessReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseAssessmentActionEffectivenessReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseAssessmentActionEffectivenessReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseAssessmentActionEffectivenessReviewController::class, 'destroy'])->name('destroy');
    });
