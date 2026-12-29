<?php

use App\Http\Controllers\LearnerPracticeSkillImprovementEvidenceAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-practice-skill-improvement-evidence-assessments')->name('learner-practice-skill-improvement-evidence-assessments.')->group(function () {
    Route::get('/', [LearnerPracticeSkillImprovementEvidenceAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerPracticeSkillImprovementEvidenceAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerPracticeSkillImprovementEvidenceAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerPracticeSkillImprovementEvidenceAssessmentsController::class, 'show'])->name('show');
});
