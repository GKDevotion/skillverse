<?php

use App\Http\Controllers\LearningSessionQualityFeedbackAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-quality-feedback-assessments')
    ->name('sv.p665.')
    ->group(function () {
        Route::get('/', [LearningSessionQualityFeedbackAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionQualityFeedbackAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionQualityFeedbackAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningSessionQualityFeedbackAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionQualityFeedbackAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionQualityFeedbackAssessmentsController::class, 'destroy'])->name('destroy');
    });
