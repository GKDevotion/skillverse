<?php

use App\Http\Controllers\LearningActivitySkillReinforcementReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-skill-reinforcement-reviews')
    ->name('sv.p772.')
    ->group(function () {
        Route::get('/', [LearningActivitySkillReinforcementReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivitySkillReinforcementReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningActivitySkillReinforcementReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivitySkillReinforcementReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningActivitySkillReinforcementReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivitySkillReinforcementReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivitySkillReinforcementReviewsController::class, 'destroy'])->name('destroy');
    });
