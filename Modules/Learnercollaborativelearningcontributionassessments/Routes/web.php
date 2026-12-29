<?php

use App\Http\Controllers\LearnercollaborativelearningcontributionassessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-collaborative-learning-contribution-assessments')
    ->name('sv.p739.')
    ->group(function () {
        Route::get('/', [LearnercollaborativelearningcontributionassessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnercollaborativelearningcontributionassessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnercollaborativelearningcontributionassessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnercollaborativelearningcontributionassessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnercollaborativelearningcontributionassessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnercollaborativelearningcontributionassessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnercollaborativelearningcontributionassessmentsController::class, 'destroy'])->name('destroy');
    });
