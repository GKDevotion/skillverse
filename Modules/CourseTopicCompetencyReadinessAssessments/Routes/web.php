<?php

use App\Http\Controllers\CourseTopicCompetencyReadinessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-topic-competency-readiness-assessments')
    ->name('sv.p680.')
    ->group(function () {
        Route::get('/', [CourseTopicCompetencyReadinessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseTopicCompetencyReadinessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseTopicCompetencyReadinessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseTopicCompetencyReadinessAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseTopicCompetencyReadinessAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseTopicCompetencyReadinessAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseTopicCompetencyReadinessAssessmentController::class, 'destroy'])->name('destroy');
    });
