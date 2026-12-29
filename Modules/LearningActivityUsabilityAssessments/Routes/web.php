<?php

use App\Http\Controllers\LearningActivityUsabilityAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-usability-assessments')
    ->name('sv.p598.')
    ->group(function () {
        Route::get('/', [LearningActivityUsabilityAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityUsabilityAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityUsabilityAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningActivityUsabilityAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityUsabilityAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityUsabilityAssessmentController::class, 'destroy'])->name('destroy');
    });
