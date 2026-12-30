<?php

use App\Http\Controllers\LearnerPracticalSkillEvidenceValidationAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practical-skill-evidence-validation-assessments')
    ->name('learner-practical-skill-evidence-validation-assessments.')
    ->group(function () {
        Route::get('/', [LearnerPracticalSkillEvidenceValidationAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticalSkillEvidenceValidationAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticalSkillEvidenceValidationAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPracticalSkillEvidenceValidationAssessmentController::class, 'show'])->name('show');
    });
