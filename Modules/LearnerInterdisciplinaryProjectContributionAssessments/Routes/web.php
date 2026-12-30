<?php

use App\Http\Controllers\LearnerInterdisciplinaryProjectContributionAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-interdisciplinary-project-contribution-assessments')
    ->name('learner-interdisciplinary-project-contribution-assessments.')
    ->group(function () {
        Route::get('/', [LearnerInterdisciplinaryProjectContributionAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerInterdisciplinaryProjectContributionAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerInterdisciplinaryProjectContributionAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerInterdisciplinaryProjectContributionAssessmentController::class, 'show'])->name('show');
    });
