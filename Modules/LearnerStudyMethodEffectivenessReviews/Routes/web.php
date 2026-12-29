<?php

use App\Http\Controllers\LearnerStudyMethodEffectivenessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-method-effectiveness-reviews')
    ->name('sv.p754.')
    ->group(function () {
        Route::get('/', [LearnerStudyMethodEffectivenessReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyMethodEffectivenessReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyMethodEffectivenessReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerStudyMethodEffectivenessReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerStudyMethodEffectivenessReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyMethodEffectivenessReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyMethodEffectivenessReviewsController::class, 'destroy'])->name('destroy');
    });
