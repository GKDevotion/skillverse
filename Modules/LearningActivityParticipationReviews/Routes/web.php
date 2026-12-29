<?php

use App\Http\Controllers\LearningActivityParticipationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-participation-reviews')
    ->name('sv.p541.')
    ->group(function () {
        Route::get('/', [LearningActivityParticipationReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityParticipationReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityParticipationReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityParticipationReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningActivityParticipationReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityParticipationReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityParticipationReviewsController::class, 'destroy'])->name('destroy');
    });
