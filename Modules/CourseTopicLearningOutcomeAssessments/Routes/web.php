<?php

use App\Http\Controllers\CourseTopicLearningOutcomeAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-topic-learning-outcome-assessments')
    ->name('sv.p650.')
    ->group(function () {
        Route::get('/', [CourseTopicLearningOutcomeAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [CourseTopicLearningOutcomeAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [CourseTopicLearningOutcomeAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseTopicLearningOutcomeAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseTopicLearningOutcomeAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseTopicLearningOutcomeAssessmentsController::class, 'destroy'])->name('destroy');
    });
