<?php

use App\Http\Controllers\LearnerPracticeSkillRetentionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-skill-retention-reviews')
    ->name('sv.p669.')
    ->group(function () {
        Route::get('/', [LearnerPracticeSkillRetentionReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeSkillRetentionReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeSkillRetentionReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPracticeSkillRetentionReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerPracticeSkillRetentionReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPracticeSkillRetentionReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPracticeSkillRetentionReviewController::class, 'destroy'])->name('destroy');
    });
