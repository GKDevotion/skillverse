<?php

use App\Http\Controllers\CourseAppliedPortfolioAchievementAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-applied-portfolio-achievement-assessments')
    ->name('course-applied-portfolio-achievement-assessments.')
    ->group(function () {
        Route::get('/', [CourseAppliedPortfolioAchievementAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseAppliedPortfolioAchievementAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseAppliedPortfolioAchievementAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseAppliedPortfolioAchievementAssessmentController::class, 'show'])->name('show');
    });
