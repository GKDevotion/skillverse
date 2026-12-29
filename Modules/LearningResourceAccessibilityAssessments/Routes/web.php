<?php

use App\Http\Controllers\LearningResourceAccessibilityAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-accessibility-assessments')
    ->name('sv.p588.')
    ->group(function () {
        Route::get('/', [LearningResourceAccessibilityAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceAccessibilityAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceAccessibilityAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningResourceAccessibilityAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceAccessibilityAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceAccessibilityAssessmentController::class, 'destroy'])->name('destroy');
    });
