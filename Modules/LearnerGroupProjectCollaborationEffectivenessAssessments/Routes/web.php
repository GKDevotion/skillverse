<?php

use App\Http\Controllers\LearnerGroupProjectCollaborationEffectivenessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-group-project-collaboration-effectiveness-assessments')
    ->name('learner-group-project-collaboration-effectiveness-assessments.')
    ->group(function () {
        Route::get('/', [LearnerGroupProjectCollaborationEffectivenessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerGroupProjectCollaborationEffectivenessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerGroupProjectCollaborationEffectivenessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerGroupProjectCollaborationEffectivenessAssessmentController::class, 'show'])->name('show');
    });
