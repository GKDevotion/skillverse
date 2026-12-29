<?php

use App\Http\Controllers\CourseLearningSupportEvaluationsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-support-evaluations')
    ->name('sv.p543.')
    ->group(function () {
        Route::get('/', [CourseLearningSupportEvaluationsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningSupportEvaluationsController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningSupportEvaluationsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLearningSupportEvaluationsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLearningSupportEvaluationsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningSupportEvaluationsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningSupportEvaluationsController::class, 'destroy'])->name('destroy');
    });
