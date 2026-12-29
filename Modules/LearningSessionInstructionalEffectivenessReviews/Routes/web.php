<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningSessionInstructionalEffectivenessReviewsController;

Route::middleware(['web', 'auth'])->prefix('learning-session-instructional-effectiveness-reviews')->name('sv.p735.')->group(function () {
    Route::get('/', [LearningSessionInstructionalEffectivenessReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningSessionInstructionalEffectivenessReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningSessionInstructionalEffectivenessReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningSessionInstructionalEffectivenessReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningSessionInstructionalEffectivenessReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningSessionInstructionalEffectivenessReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningSessionInstructionalEffectivenessReviewsController::class, 'destroy'])->name('destroy');
});
