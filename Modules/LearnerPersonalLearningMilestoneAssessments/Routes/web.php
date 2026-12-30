<?php

use App\Http\Controllers\LearnerPersonalLearningMilestoneAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-personal-learning-milestone-assessments')
    ->name('learner-personal-learning-milestone-assessments.')
    ->group(function () {
        Route::get('/', [LearnerPersonalLearningMilestoneAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPersonalLearningMilestoneAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerPersonalLearningMilestoneAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPersonalLearningMilestoneAssessmentController::class, 'show'])->name('show');
    });
