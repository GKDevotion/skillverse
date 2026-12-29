<?php

use App\Http\Controllers\CourseTopicApplicationReadinessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-topic-application-readiness-assessments')
    ->name('sv.p670.')
    ->group(function () {
        Route::get('/', [CourseTopicApplicationReadinessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseTopicApplicationReadinessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseTopicApplicationReadinessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseTopicApplicationReadinessAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseTopicApplicationReadinessAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseTopicApplicationReadinessAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseTopicApplicationReadinessAssessmentController::class, 'destroy'])->name('destroy');
    });
