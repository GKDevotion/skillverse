<?php

use App\Http\Controllers\LearningResourcePracticalValueAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-practical-value-assessments')
    ->name('sv.p668.')
    ->group(function () {
        Route::get('/', [LearningResourcePracticalValueAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourcePracticalValueAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningResourcePracticalValueAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourcePracticalValueAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningResourcePracticalValueAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourcePracticalValueAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourcePracticalValueAssessmentController::class, 'destroy'])->name('destroy');
    });
