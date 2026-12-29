<?php

use App\Http\Controllers\LearnerSkillDevelopmentPlanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-skill-development-plans')
    ->name('sv.p516.')
    ->group(function () {
        Route::get('/', [LearnerSkillDevelopmentPlanController::class, 'index'])->name('index');
        Route::get('/create', [LearnerSkillDevelopmentPlanController::class, 'create'])->name('create');
        Route::post('/', [LearnerSkillDevelopmentPlanController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerSkillDevelopmentPlanController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerSkillDevelopmentPlanController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerSkillDevelopmentPlanController::class, 'destroy'])->name('destroy');
    });
