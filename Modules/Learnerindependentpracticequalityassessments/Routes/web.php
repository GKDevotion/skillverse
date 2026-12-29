<?php

use App\Http\Controllers\LearnerindependentpracticequalityassessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-independent-practice-quality-assessments')
    ->name('sv.p741.')
    ->group(function () {
        Route::get('/', [LearnerindependentpracticequalityassessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerindependentpracticequalityassessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerindependentpracticequalityassessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerindependentpracticequalityassessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerindependentpracticequalityassessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerindependentpracticequalityassessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerindependentpracticequalityassessmentsController::class, 'destroy'])->name('destroy');
    });
