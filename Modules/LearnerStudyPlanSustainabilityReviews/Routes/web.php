<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerStudyPlanSustainabilityReviewsController;

Route::middleware(['web', 'auth'])->prefix('learner-study-plan-sustainability-reviews')->name('sv.p704.')->group(function () {
    Route::get('/', [LearnerStudyPlanSustainabilityReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerStudyPlanSustainabilityReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerStudyPlanSustainabilityReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerStudyPlanSustainabilityReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerStudyPlanSustainabilityReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerStudyPlanSustainabilityReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerStudyPlanSustainabilityReviewsController::class, 'destroy'])->name('destroy');
});
