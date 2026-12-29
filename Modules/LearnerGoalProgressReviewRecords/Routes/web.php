<?php

use App\Http\Controllers\LearnerGoalProgressReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-goal-progress-review-records')->name('sv.p483.')->group(function () {
    Route::get('/', [LearnerGoalProgressReviewRecordController::class, 'index'])->name('index');
    Route::get('/create', [LearnerGoalProgressReviewRecordController::class, 'create'])->name('create');
    Route::post('/', [LearnerGoalProgressReviewRecordController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearnerGoalProgressReviewRecordController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerGoalProgressReviewRecordController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerGoalProgressReviewRecordController::class, 'destroy'])->name('destroy');
});
