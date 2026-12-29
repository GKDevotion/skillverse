<?php

use App\Http\Controllers\CourseLearningSequenceEffectivenessAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-sequence-effectiveness-assessments')
    ->name('sv.p757.')
    ->group(function () {
        Route::get('/', [CourseLearningSequenceEffectivenessAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningSequenceEffectivenessAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningSequenceEffectivenessAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLearningSequenceEffectivenessAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLearningSequenceEffectivenessAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningSequenceEffectivenessAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningSequenceEffectivenessAssessmentsController::class, 'destroy'])->name('destroy');
    });
