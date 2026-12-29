<?php

use App\Http\Controllers\LearningPathProgressReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-path-progress-review-records')->name('sv.p478.')->group(function () {
    Route::get('/', [LearningPathProgressReviewRecordController::class, 'index'])->name('index');
    Route::get('/create', [LearningPathProgressReviewRecordController::class, 'create'])->name('create');
    Route::post('/', [LearningPathProgressReviewRecordController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearningPathProgressReviewRecordController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningPathProgressReviewRecordController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningPathProgressReviewRecordController::class, 'destroy'])->name('destroy');
});
