<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerPracticeSkillProgressReviewsController;

Route::middleware(['web', 'auth'])->prefix('learner-practice-skill-progress-reviews')->name('sv.p699.')->group(function () {
    Route::get('/', [LearnerPracticeSkillProgressReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerPracticeSkillProgressReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearnerPracticeSkillProgressReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerPracticeSkillProgressReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerPracticeSkillProgressReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerPracticeSkillProgressReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerPracticeSkillProgressReviewsController::class, 'destroy'])->name('destroy');
});
