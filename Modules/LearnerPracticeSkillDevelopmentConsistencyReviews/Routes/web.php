<?php

use App\Http\Controllers\LearnerPracticeSkillDevelopmentConsistencyReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-practice-skill-development-consistency-reviews')->name('learner-practice-skill-development-consistency-reviews.')->group(function () {
    Route::get('/', [LearnerPracticeSkillDevelopmentConsistencyReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerPracticeSkillDevelopmentConsistencyReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerPracticeSkillDevelopmentConsistencyReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerPracticeSkillDevelopmentConsistencyReviewsController::class, 'show'])->name('show');
});
