<?php

use App\Http\Controllers\LearnerSkillApplicationAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-skill-application-assessments')
    ->name('sv.p604.')
    ->group(function () {
        Route::get('/', [LearnerSkillApplicationAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerSkillApplicationAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerSkillApplicationAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerSkillApplicationAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerSkillApplicationAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerSkillApplicationAssessmentController::class, 'destroy'])->name('destroy');
    });
