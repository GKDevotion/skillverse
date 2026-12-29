<?php

use App\Http\Controllers\LearningSessionFacilitationEffectivenessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-facilitation-effectiveness-assessments')
    ->name('sv.p685.')
    ->group(function () {
        Route::get('/', [LearningSessionFacilitationEffectivenessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionFacilitationEffectivenessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionFacilitationEffectivenessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionFacilitationEffectivenessAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningSessionFacilitationEffectivenessAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionFacilitationEffectivenessAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionFacilitationEffectivenessAssessmentController::class, 'destroy'])->name('destroy');
    });
