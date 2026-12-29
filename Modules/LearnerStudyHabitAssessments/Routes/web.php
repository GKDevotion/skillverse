<?php

use App\Http\Controllers\LearnerStudyHabitAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-habit-assessments')
    ->name('sv.p539.')
    ->group(function () {
        Route::get('/', [LearnerStudyHabitAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyHabitAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyHabitAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerStudyHabitAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerStudyHabitAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyHabitAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyHabitAssessmentsController::class, 'destroy'])->name('destroy');
    });
