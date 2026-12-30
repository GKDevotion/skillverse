<?php

use App\Http\Controllers\LearningResourceAnalyticalReasoningDevelopmentAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-resource-analytical-reasoning-development-assessments')->name('learning-resource-analytical-reasoning-development-assessments.')->group(function () {
    Route::get('/', [LearningResourceAnalyticalReasoningDevelopmentAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourceAnalyticalReasoningDevelopmentAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearningResourceAnalyticalReasoningDevelopmentAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningResourceAnalyticalReasoningDevelopmentAssessmentsController::class, 'show'])->name('show');
});
