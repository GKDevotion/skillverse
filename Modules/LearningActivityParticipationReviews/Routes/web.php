<?php

use App\Http\Controllers\LearningActivityParticipationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-participation-reviews')
    ->name('sv.p491.')
    ->group(function () {
        Route::get('/', [LearningActivityParticipationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityParticipationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityParticipationReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningActivityParticipationReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityParticipationReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityParticipationReviewController::class, 'destroy'])->name('destroy');
    });
