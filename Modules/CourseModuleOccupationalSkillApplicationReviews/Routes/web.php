<?php

use App\Http\Controllers\CourseModuleOccupationalSkillApplicationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-module-occupational-skill-application-reviews')
    ->name('course-module-occupational-skill-application-reviews.')
    ->group(function () {
        Route::get('/', [CourseModuleOccupationalSkillApplicationReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseModuleOccupationalSkillApplicationReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseModuleOccupationalSkillApplicationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseModuleOccupationalSkillApplicationReviewController::class, 'show'])->name('show');
    });
