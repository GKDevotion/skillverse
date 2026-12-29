<?php

use App\Http\Controllers\LearnerPracticeSkillApplicationAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-skill-application-assessments')
    ->name('sv.p689.')
    ->group(function () {
        Route::get('/', [LearnerPracticeSkillApplicationAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeSkillApplicationAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeSkillApplicationAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPracticeSkillApplicationAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerPracticeSkillApplicationAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPracticeSkillApplicationAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPracticeSkillApplicationAssessmentController::class, 'destroy'])->name('destroy');
    });
