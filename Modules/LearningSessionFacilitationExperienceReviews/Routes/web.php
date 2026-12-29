<?php

use App\Http\Controllers\LearningSessionFacilitationExperienceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-facilitation-experience-reviews')
    ->name('sv.p695.')
    ->group(function () {
        Route::get('/', [LearningSessionFacilitationExperienceReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionFacilitationExperienceReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionFacilitationExperienceReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionFacilitationExperienceReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningSessionFacilitationExperienceReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionFacilitationExperienceReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionFacilitationExperienceReviewController::class, 'destroy'])->name('destroy');
    });
