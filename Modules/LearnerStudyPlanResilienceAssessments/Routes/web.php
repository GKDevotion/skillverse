<?php

use App\Http\Controllers\LearnerStudyPlanResilienceAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-plan-resilience-assessments')
    ->name('sv.p694.')
    ->group(function () {
        Route::get('/', [LearnerStudyPlanResilienceAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyPlanResilienceAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyPlanResilienceAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerStudyPlanResilienceAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerStudyPlanResilienceAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyPlanResilienceAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyPlanResilienceAssessmentController::class, 'destroy'])->name('destroy');
    });
