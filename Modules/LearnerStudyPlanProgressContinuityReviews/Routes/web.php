<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerStudyPlanProgressContinuityReviewsController;

Route::middleware(['web', 'auth'])->prefix('learner-study-plan-progress-continuity-reviews')->name('sv.p724.')->group(function () {
    Route::get('/', [LearnerStudyPlanProgressContinuityReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerStudyPlanProgressContinuityReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerStudyPlanProgressContinuityReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerStudyPlanProgressContinuityReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerStudyPlanProgressContinuityReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerStudyPlanProgressContinuityReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerStudyPlanProgressContinuityReviewsController::class, 'destroy'])->name('destroy');
});
