<?php

use App\Http\Controllers\LearningSessionFacilitationQualityAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-facilitation-quality-assessments')
    ->name('sv.p675.')
    ->group(function () {
        Route::get('/', [LearningSessionFacilitationQualityAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionFacilitationQualityAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionFacilitationQualityAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionFacilitationQualityAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningSessionFacilitationQualityAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionFacilitationQualityAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionFacilitationQualityAssessmentController::class, 'destroy'])->name('destroy');
    });
