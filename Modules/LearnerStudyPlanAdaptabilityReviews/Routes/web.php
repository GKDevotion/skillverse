<?php

use App\Http\Controllers\LearnerStudyPlanAdaptabilityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-plan-adaptability-reviews')
    ->name('sv.p674.')
    ->group(function () {
        Route::get('/', [LearnerStudyPlanAdaptabilityReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyPlanAdaptabilityReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyPlanAdaptabilityReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerStudyPlanAdaptabilityReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerStudyPlanAdaptabilityReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyPlanAdaptabilityReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyPlanAdaptabilityReviewController::class, 'destroy'])->name('destroy');
    });
