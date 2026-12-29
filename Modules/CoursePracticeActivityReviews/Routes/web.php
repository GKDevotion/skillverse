<?php

use App\Http\Controllers\CoursePracticeActivityReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-practice-activity-reviews')
    ->name('sv.p537.')
    ->group(function () {
        Route::get('/', [CoursePracticeActivityReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CoursePracticeActivityReviewsController::class, 'create'])->name('create');
        Route::post('/', [CoursePracticeActivityReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CoursePracticeActivityReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CoursePracticeActivityReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CoursePracticeActivityReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CoursePracticeActivityReviewsController::class, 'destroy'])->name('destroy');
    });
