<?php

use App\Http\Controllers\LearningSessionParticipationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-participation-reviews')
    ->name('sv.p582.')
    ->group(function () {
        Route::get('/', [LearningSessionParticipationReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionParticipationReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionParticipationReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningSessionParticipationReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionParticipationReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionParticipationReviewController::class, 'destroy'])->name('destroy');
    });
