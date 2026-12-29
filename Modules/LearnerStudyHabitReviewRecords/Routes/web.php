<?php

use App\Http\Controllers\LearnerStudyHabitReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-study-habit-review-records')->name('sv.p496.')->group(function () {
    Route::get('/', [LearnerStudyHabitReviewRecordController::class, 'index'])->name('index');
    Route::get('/create', [LearnerStudyHabitReviewRecordController::class, 'create'])->name('create');
    Route::post('/', [LearnerStudyHabitReviewRecordController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearnerStudyHabitReviewRecordController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerStudyHabitReviewRecordController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerStudyHabitReviewRecordController::class, 'destroy'])->name('destroy');
});
