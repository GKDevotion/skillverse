<?php

use App\Http\Controllers\CourselearningoutcomeprogressreviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-outcome-progress-reviews')
    ->name('sv.p743.')
    ->group(function () {
        Route::get('/', [CourselearningoutcomeprogressreviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourselearningoutcomeprogressreviewsController::class, 'create'])->name('create');
        Route::post('/', [CourselearningoutcomeprogressreviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourselearningoutcomeprogressreviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourselearningoutcomeprogressreviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourselearningoutcomeprogressreviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourselearningoutcomeprogressreviewsController::class, 'destroy'])->name('destroy');
    });
