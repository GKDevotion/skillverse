<?php

use App\Http\Controllers\CourseModuleProfessionalSkillReadinessReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-module-professional-skill-readiness-reviews')
    ->name('course-module-professional-skill-readiness-reviews.')
    ->group(function () {
        Route::get('/', [CourseModuleProfessionalSkillReadinessReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseModuleProfessionalSkillReadinessReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseModuleProfessionalSkillReadinessReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseModuleProfessionalSkillReadinessReviewController::class, 'show'])->name('show');
    });
