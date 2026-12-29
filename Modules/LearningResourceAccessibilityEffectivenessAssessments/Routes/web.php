<?php

use App\Http\Controllers\LearningResourceAccessibilityEffectivenessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-accessibility-effectiveness-assessments')
    ->name('sv.p678.')
    ->group(function () {
        Route::get('/', [LearningResourceAccessibilityEffectivenessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceAccessibilityEffectivenessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceAccessibilityEffectivenessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceAccessibilityEffectivenessAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningResourceAccessibilityEffectivenessAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceAccessibilityEffectivenessAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceAccessibilityEffectivenessAssessmentController::class, 'destroy'])->name('destroy');
    });
