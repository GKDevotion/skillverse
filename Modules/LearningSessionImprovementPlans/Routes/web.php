<?php

use App\Http\Controllers\LearningSessionImprovementPlanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-improvement-plans')
    ->name('sv.p534.')
    ->group(function () {
        Route::get('/', [LearningSessionImprovementPlanController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionImprovementPlanController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionImprovementPlanController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningSessionImprovementPlanController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionImprovementPlanController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionImprovementPlanController::class, 'destroy'])->name('destroy');
    });
