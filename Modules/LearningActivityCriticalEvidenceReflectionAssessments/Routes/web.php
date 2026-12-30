<?php

use App\Http\Controllers\LearningActivityCriticalEvidenceReflectionAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-critical-evidence-reflection-assessments')
    ->name('learning-activity-critical-evidence-reflection-assessments.')
    ->group(function () {
        Route::get('/', [LearningActivityCriticalEvidenceReflectionAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityCriticalEvidenceReflectionAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityCriticalEvidenceReflectionAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityCriticalEvidenceReflectionAssessmentController::class, 'show'])->name('show');
    });
