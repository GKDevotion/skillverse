<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningActivityParticipationEffectivenessReviewsController;

Route::middleware(['web', 'auth'])->prefix('learning-activity-participation-effectiveness-reviews')->name('sv.p722.')->group(function () {
    Route::get('/', [LearningActivityParticipationEffectivenessReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningActivityParticipationEffectivenessReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningActivityParticipationEffectivenessReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningActivityParticipationEffectivenessReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningActivityParticipationEffectivenessReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningActivityParticipationEffectivenessReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningActivityParticipationEffectivenessReviewsController::class, 'destroy'])->name('destroy');
});
