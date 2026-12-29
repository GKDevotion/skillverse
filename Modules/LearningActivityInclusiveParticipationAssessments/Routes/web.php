<?php

use App\Http\Controllers\LearningActivityInclusiveParticipationAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-inclusive-participation-assessments')
    ->name('sv.p692.')
    ->group(function () {
        Route::get('/', [LearningActivityInclusiveParticipationAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityInclusiveParticipationAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityInclusiveParticipationAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityInclusiveParticipationAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningActivityInclusiveParticipationAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityInclusiveParticipationAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityInclusiveParticipationAssessmentController::class, 'destroy'])->name('destroy');
    });
