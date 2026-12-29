<?php

use App\Http\Controllers\CourseLearningContentRelevanceAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-content-relevance-assessments')
    ->name('sv.p767.')
    ->group(function () {
        Route::get('/', [CourseLearningContentRelevanceAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningContentRelevanceAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningContentRelevanceAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLearningContentRelevanceAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLearningContentRelevanceAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningContentRelevanceAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningContentRelevanceAssessmentsController::class, 'destroy'])->name('destroy');
    });
