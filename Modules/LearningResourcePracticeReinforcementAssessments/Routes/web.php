<?php

use App\Http\Controllers\LearningResourcePracticeReinforcementAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-practice-reinforcement-assessments')
    ->name('sv.p748.')
    ->group(function () {
        Route::get('/', [LearningResourcePracticeReinforcementAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourcePracticeReinforcementAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningResourcePracticeReinforcementAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourcePracticeReinforcementAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningResourcePracticeReinforcementAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourcePracticeReinforcementAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourcePracticeReinforcementAssessmentsController::class, 'destroy'])->name('destroy');
    });
