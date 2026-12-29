<?php

use App\Http\Controllers\CourseTopicMasteryAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-topic-mastery-assessments')
    ->name('sv.p660.')
    ->group(function () {
        Route::get('/', [CourseTopicMasteryAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [CourseTopicMasteryAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [CourseTopicMasteryAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseTopicMasteryAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseTopicMasteryAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseTopicMasteryAssessmentsController::class, 'destroy'])->name('destroy');
    });
