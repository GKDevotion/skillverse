<?php

use App\Http\Controllers\LearningSessionLongTermApplicationImpactAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-long-term-application-impact-assessments')
    ->name('learning-session-long-term-application-impact-assessments.')
    ->group(function () {
        Route::get('/', [LearningSessionLongTermApplicationImpactAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionLongTermApplicationImpactAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionLongTermApplicationImpactAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionLongTermApplicationImpactAssessmentController::class, 'show'])->name('show');
    });
