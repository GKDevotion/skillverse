<?php

use App\Http\Controllers\CourseModuleSkillPracticeReadinessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-module-skill-practice-readiness-reviews')
    ->name('sv.p760.')
    ->group(function () {
        Route::get('/', [CourseModuleSkillPracticeReadinessReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseModuleSkillPracticeReadinessReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseModuleSkillPracticeReadinessReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseModuleSkillPracticeReadinessReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseModuleSkillPracticeReadinessReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseModuleSkillPracticeReadinessReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseModuleSkillPracticeReadinessReviewsController::class, 'destroy'])->name('destroy');
    });
