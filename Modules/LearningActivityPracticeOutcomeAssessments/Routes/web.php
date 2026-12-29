<?php

use App\Http\Controllers\LearningActivityPracticeOutcomeAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-practice-outcome-assessments')
    ->name('sv.p752.')
    ->group(function () {
        Route::get('/', [LearningActivityPracticeOutcomeAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityPracticeOutcomeAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityPracticeOutcomeAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityPracticeOutcomeAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningActivityPracticeOutcomeAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityPracticeOutcomeAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityPracticeOutcomeAssessmentsController::class, 'destroy'])->name('destroy');
    });
