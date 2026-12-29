<?php

use App\Http\Controllers\LearnerGroupLearningEngagementAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-group-learning-engagement-assessments')
    ->name('sv.p759.')
    ->group(function () {
        Route::get('/', [LearnerGroupLearningEngagementAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerGroupLearningEngagementAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerGroupLearningEngagementAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerGroupLearningEngagementAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerGroupLearningEngagementAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerGroupLearningEngagementAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerGroupLearningEngagementAssessmentsController::class, 'destroy'])->name('destroy');
    });
