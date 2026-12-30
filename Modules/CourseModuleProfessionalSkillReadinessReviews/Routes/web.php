<?php

use App\Http\Controllers\CourseModuleProfessionalSkillReadinessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-module-professional-skill-readiness-reviews')->name('course-module-professional-skill-readiness-reviews.')->group(function () {
    Route::get('/', [CourseModuleProfessionalSkillReadinessReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseModuleProfessionalSkillReadinessReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseModuleProfessionalSkillReadinessReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseModuleProfessionalSkillReadinessReviewsController::class, 'show'])->name('show');
});
