<?php

use App\Http\Controllers\LearnerSkillDemonstrationEvidenceQualityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-skill-demonstration-evidence-quality-reviews')
    ->name('learner-skill-demonstration-evidence-quality-reviews.')
    ->group(function () {
        Route::get('/', [LearnerSkillDemonstrationEvidenceQualityReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerSkillDemonstrationEvidenceQualityReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerSkillDemonstrationEvidenceQualityReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerSkillDemonstrationEvidenceQualityReviewController::class, 'show'])->name('show');
    });
