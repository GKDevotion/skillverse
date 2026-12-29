<?php

use App\Http\Controllers\CourseFeedbackTrendReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-feedback-trend-reviews')->name('sv.p503.')->group(function () {
    Route::get('/', [CourseFeedbackTrendReviewController::class, 'index'])->name('index');
    Route::get('/create', [CourseFeedbackTrendReviewController::class, 'create'])->name('create');
    Route::post('/', [CourseFeedbackTrendReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [CourseFeedbackTrendReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseFeedbackTrendReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseFeedbackTrendReviewController::class, 'destroy'])->name('destroy');
});
