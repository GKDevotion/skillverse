<?php

use App\Http\Controllers\LearningSessionPostTrainingApplicationAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-post-training-application-assessments')
    ->name('learning-session-post-training-application-assessments.')
    ->group(function () {
        Route::get('/', [LearningSessionPostTrainingApplicationAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionPostTrainingApplicationAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionPostTrainingApplicationAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionPostTrainingApplicationAssessmentController::class, 'show'])->name('show');
    });
