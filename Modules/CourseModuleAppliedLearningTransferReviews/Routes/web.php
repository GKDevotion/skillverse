<?php

use App\Http\Controllers\CourseModuleAppliedLearningTransferReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-module-applied-learning-transfer-reviews')->name('course-module-applied-learning-transfer-reviews.')->group(function () {
    Route::get('/', [CourseModuleAppliedLearningTransferReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseModuleAppliedLearningTransferReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseModuleAppliedLearningTransferReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseModuleAppliedLearningTransferReviewsController::class, 'show'])->name('show');
});
