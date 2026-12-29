<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningSessionInstructionalSupportReviewsController;

Route::middleware(['web', 'auth'])->prefix('learning-session-instructional-support-reviews')->name('sv.p715.')->group(function () {
    Route::get('/', [LearningSessionInstructionalSupportReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningSessionInstructionalSupportReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningSessionInstructionalSupportReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningSessionInstructionalSupportReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningSessionInstructionalSupportReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningSessionInstructionalSupportReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningSessionInstructionalSupportReviewsController::class, 'destroy'])->name('destroy');
});
