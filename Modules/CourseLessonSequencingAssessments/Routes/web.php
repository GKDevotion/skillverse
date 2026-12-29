<?php

use App\Http\Controllers\CourseLessonSequencingAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-lesson-sequencing-assessments')
    ->name('sv.p663.')
    ->group(function () {
        Route::get('/', [CourseLessonSequencingAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLessonSequencingAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [CourseLessonSequencingAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseLessonSequencingAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLessonSequencingAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLessonSequencingAssessmentsController::class, 'destroy'])->name('destroy');
    });
