<?php

use App\Http\Controllers\LearningMaterialEffectivenessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-material-effectiveness-assessments')
    ->name('sv.p585.')
    ->group(function () {
        Route::get('/', [LearningMaterialEffectivenessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningMaterialEffectivenessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningMaterialEffectivenessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningMaterialEffectivenessAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningMaterialEffectivenessAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningMaterialEffectivenessAssessmentController::class, 'destroy'])->name('destroy');
    });
