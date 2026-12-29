<?php

use App\Http\Controllers\LearningResourceEngagementAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-engagement-assessments')
    ->name('sv.p602.')
    ->group(function () {
        Route::get('/', [LearningResourceEngagementAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceEngagementAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceEngagementAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningResourceEngagementAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceEngagementAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceEngagementAssessmentController::class, 'destroy'])->name('destroy');
    });
