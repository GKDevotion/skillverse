<?php

use App\Http\Controllers\CourseTopicCoverageAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-topic-coverage-assessments')
    ->name('sv.p640.')
    ->group(function () {
        Route::get('/', [CourseTopicCoverageAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [CourseTopicCoverageAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [CourseTopicCoverageAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseTopicCoverageAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseTopicCoverageAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseTopicCoverageAssessmentsController::class, 'destroy'])->name('destroy');
    });
