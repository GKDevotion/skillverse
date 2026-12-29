<?php

use App\Http\Controllers\LearnerStudyPlanReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-study-plan-review-records')->name('sv.p477.')->group(function () {
    Route::get('/', [LearnerStudyPlanReviewRecordController::class, 'index'])->name('index');
    Route::get('/create', [LearnerStudyPlanReviewRecordController::class, 'create'])->name('create');
    Route::post('/', [LearnerStudyPlanReviewRecordController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearnerStudyPlanReviewRecordController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerStudyPlanReviewRecordController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerStudyPlanReviewRecordController::class, 'destroy'])->name('destroy');
});
