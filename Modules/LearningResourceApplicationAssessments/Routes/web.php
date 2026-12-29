<?php

use App\Http\Controllers\LearningResourceApplicationAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-application-assessments')
    ->name('sv.p648.')
    ->group(function () {
        Route::get('/', [LearningResourceApplicationAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceApplicationAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceApplicationAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningResourceApplicationAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceApplicationAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceApplicationAssessmentsController::class, 'destroy'])->name('destroy');
    });
