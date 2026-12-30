<?php

use App\Http\Controllers\LearningResourceSourceEvaluationCompetencyReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-source-evaluation-competency-reviews')
    ->name('learning-resource-source-evaluation-competency-reviews.')
    ->group(function () {
        Route::get('/', [LearningResourceSourceEvaluationCompetencyReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceSourceEvaluationCompetencyReviewController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceSourceEvaluationCompetencyReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceSourceEvaluationCompetencyReviewController::class, 'show'])->name('show');
    });
