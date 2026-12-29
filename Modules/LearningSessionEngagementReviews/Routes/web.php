<?php

use App\Http\Controllers\LearningSessionEngagementReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-session-engagement-reviews')->name('sv.p615.')->group(function () {
    Route::get('/', [LearningSessionEngagementReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningSessionEngagementReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningSessionEngagementReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningSessionEngagementReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningSessionEngagementReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningSessionEngagementReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningSessionEngagementReviewsController::class, 'destroy'])->name('destroy');
});
