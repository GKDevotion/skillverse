<?php

use App\Http\Controllers\LearnerSkillDevelopmentReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-skill-development-reviews')->name('sv.p574.')->group(function () {
    Route::get('/', [LearnerSkillDevelopmentReviewController::class, 'index'])->name('index');
    Route::get('/create', [LearnerSkillDevelopmentReviewController::class, 'create'])->name('create');
    Route::post('/', [LearnerSkillDevelopmentReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearnerSkillDevelopmentReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerSkillDevelopmentReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerSkillDevelopmentReviewController::class, 'destroy'])->name('destroy');
});
