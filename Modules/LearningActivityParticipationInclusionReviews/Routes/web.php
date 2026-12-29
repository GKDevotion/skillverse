<?php

use App\Http\Controllers\LearningActivityParticipationInclusionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-participation-inclusion-reviews')
    ->name('sv.p682.')
    ->group(function () {
        Route::get('/', [LearningActivityParticipationInclusionReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityParticipationInclusionReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityParticipationInclusionReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityParticipationInclusionReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningActivityParticipationInclusionReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityParticipationInclusionReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityParticipationInclusionReviewController::class, 'destroy'])->name('destroy');
    });
