<?php

use App\Http\Controllers\CourseModuleWorkplaceScenarioReadinessReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-module-workplace-scenario-readiness-reviews')
    ->name('course-module-workplace-scenario-readiness-reviews.')
    ->group(function () {
        Route::get('/', [CourseModuleWorkplaceScenarioReadinessReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseModuleWorkplaceScenarioReadinessReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseModuleWorkplaceScenarioReadinessReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseModuleWorkplaceScenarioReadinessReviewController::class, 'show'])->name('show');
    });
