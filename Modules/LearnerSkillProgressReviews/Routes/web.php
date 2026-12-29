<?php

use App\Http\Controllers\LearnerSkillProgressReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-skill-progress-reviews')
    ->name('sv.p584.')
    ->group(function () {
        Route::get('/', [LearnerSkillProgressReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerSkillProgressReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerSkillProgressReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerSkillProgressReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerSkillProgressReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerSkillProgressReviewController::class, 'destroy'])->name('destroy');
    });
