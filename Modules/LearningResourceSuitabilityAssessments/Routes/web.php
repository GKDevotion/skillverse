<?php

use App\Http\Controllers\LearningResourceSuitabilityAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-suitability-assessments')
    ->name('sv.p638.')
    ->group(function () {
        Route::get('/', [LearningResourceSuitabilityAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceSuitabilityAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceSuitabilityAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningResourceSuitabilityAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceSuitabilityAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceSuitabilityAssessmentsController::class, 'destroy'])->name('destroy');
    });
