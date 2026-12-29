<?php

use App\Http\Controllers\LearningActivityAccommodationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-accommodation-reviews')
    ->name('sv.p662.')
    ->group(function () {
        Route::get('/', [LearningActivityAccommodationReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityAccommodationReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityAccommodationReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningActivityAccommodationReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityAccommodationReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityAccommodationReviewsController::class, 'destroy'])->name('destroy');
    });
