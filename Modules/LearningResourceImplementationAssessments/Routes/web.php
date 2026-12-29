<?php

use App\Http\Controllers\LearningResourceImplementationAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-implementation-assessments')
    ->name('sv.p658.')
    ->group(function () {
        Route::get('/', [LearningResourceImplementationAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceImplementationAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceImplementationAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningResourceImplementationAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceImplementationAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceImplementationAssessmentsController::class, 'destroy'])->name('destroy');
    });
