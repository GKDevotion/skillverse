<?php

use App\Http\Controllers\LearningSessionRetentionFollowUpAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-retention-follow-up-assessments')
    ->name('learning-session-retention-follow-up-assessments.')
    ->group(function () {
        Route::get('/', [LearningSessionRetentionFollowUpAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionRetentionFollowUpAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionRetentionFollowUpAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionRetentionFollowUpAssessmentController::class, 'show'])->name('show');
    });
