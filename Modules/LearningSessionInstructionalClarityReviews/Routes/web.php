<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningSessionInstructionalClarityReviewsController;

Route::middleware(['web', 'auth'])->prefix('learning-session-instructional-clarity-reviews')->name('sv.p705.')->group(function () {
    Route::get('/', [LearningSessionInstructionalClarityReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningSessionInstructionalClarityReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningSessionInstructionalClarityReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningSessionInstructionalClarityReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningSessionInstructionalClarityReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningSessionInstructionalClarityReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningSessionInstructionalClarityReviewsController::class, 'destroy'])->name('destroy');
});
