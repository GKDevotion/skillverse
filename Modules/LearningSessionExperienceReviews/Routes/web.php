<?php

use App\Http\Controllers\LearningSessionExperienceReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-experience-reviews')
    ->name('sv.p655.')
    ->group(function () {
        Route::get('/', [LearningSessionExperienceReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionExperienceReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionExperienceReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningSessionExperienceReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionExperienceReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionExperienceReviewsController::class, 'destroy'])->name('destroy');
    });
