<?php

use App\Http\Controllers\LearningResourceUsageReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-resource-usage-review-records')->name('sv.p481.')->group(function () {
    Route::get('/', [LearningResourceUsageReviewRecordController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourceUsageReviewRecordController::class, 'create'])->name('create');
    Route::post('/', [LearningResourceUsageReviewRecordController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearningResourceUsageReviewRecordController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningResourceUsageReviewRecordController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningResourceUsageReviewRecordController::class, 'destroy'])->name('destroy');
});
