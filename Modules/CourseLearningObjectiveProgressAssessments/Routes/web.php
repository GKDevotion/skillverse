<?php

use App\Http\Controllers\CourseLearningObjectiveProgressAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-objective-progress-assessments')
    ->name('sv.p773.')
    ->group(function () {
        Route::get('/', [CourseLearningObjectiveProgressAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningObjectiveProgressAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningObjectiveProgressAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLearningObjectiveProgressAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLearningObjectiveProgressAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningObjectiveProgressAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningObjectiveProgressAssessmentsController::class, 'destroy'])->name('destroy');
    });
