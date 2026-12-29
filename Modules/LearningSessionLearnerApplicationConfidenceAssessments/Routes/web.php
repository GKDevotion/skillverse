<?php

use App\Http\Controllers\LearningSessionLearnerApplicationConfidenceAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-learner-application-confidence-assessments')
    ->name('sv.p765.')
    ->group(function () {
        Route::get('/', [LearningSessionLearnerApplicationConfidenceAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionLearnerApplicationConfidenceAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionLearnerApplicationConfidenceAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionLearnerApplicationConfidenceAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningSessionLearnerApplicationConfidenceAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionLearnerApplicationConfidenceAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionLearnerApplicationConfidenceAssessmentsController::class, 'destroy'])->name('destroy');
    });
