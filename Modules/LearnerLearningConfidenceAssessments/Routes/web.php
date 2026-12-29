<?php

use App\Http\Controllers\LearnerLearningConfidenceAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-learning-confidence-assessments')
    ->name('sv.p596.')
    ->group(function () {
        Route::get('/', [LearnerLearningConfidenceAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerLearningConfidenceAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerLearningConfidenceAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerLearningConfidenceAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerLearningConfidenceAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerLearningConfidenceAssessmentController::class, 'destroy'])->name('destroy');
    });
