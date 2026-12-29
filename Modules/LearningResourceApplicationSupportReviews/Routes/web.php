<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningResourceApplicationSupportReviewsController;

Route::middleware(['web', 'auth'])->prefix('learning-resource-application-support-reviews')->name('sv.p718.')->group(function () {
    Route::get('/', [LearningResourceApplicationSupportReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourceApplicationSupportReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningResourceApplicationSupportReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningResourceApplicationSupportReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningResourceApplicationSupportReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningResourceApplicationSupportReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningResourceApplicationSupportReviewsController::class, 'destroy'])->name('destroy');
});
