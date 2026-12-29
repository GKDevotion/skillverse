<?php

use App\Http\Controllers\LearnerStudyEffectivenessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-effectiveness-assessments')
    ->name('sv.p601.')
    ->group(function () {
        Route::get('/', [LearnerStudyEffectivenessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyEffectivenessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyEffectivenessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerStudyEffectivenessAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyEffectivenessAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyEffectivenessAssessmentController::class, 'destroy'])->name('destroy');
    });
