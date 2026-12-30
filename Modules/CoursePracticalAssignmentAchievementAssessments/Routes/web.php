<?php

use App\Http\Controllers\CoursePracticalAssignmentAchievementAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-practical-assignment-achievement-assessments')
    ->name('course-practical-assignment-achievement-assessments.')
    ->group(function () {
        Route::get('/', [CoursePracticalAssignmentAchievementAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CoursePracticalAssignmentAchievementAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CoursePracticalAssignmentAchievementAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CoursePracticalAssignmentAchievementAssessmentController::class, 'show'])->name('show');
    });
