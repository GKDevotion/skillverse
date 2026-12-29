<?php

use App\Http\Controllers\LearningActivityInclusivityAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-inclusivity-assessments')
    ->name('sv.p642.')
    ->group(function () {
        Route::get('/', [LearningActivityInclusivityAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityInclusivityAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityInclusivityAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningActivityInclusivityAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityInclusivityAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityInclusivityAssessmentsController::class, 'destroy'])->name('destroy');
    });
