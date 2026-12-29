<?php

use App\Http\Controllers\LearnerStudyPlanFlexibilityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-plan-flexibility-reviews')
    ->name('sv.p684.')
    ->group(function () {
        Route::get('/', [LearnerStudyPlanFlexibilityReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyPlanFlexibilityReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyPlanFlexibilityReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerStudyPlanFlexibilityReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerStudyPlanFlexibilityReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyPlanFlexibilityReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyPlanFlexibilityReviewController::class, 'destroy'])->name('destroy');
    });
