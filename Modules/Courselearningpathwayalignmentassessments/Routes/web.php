<?php

use App\Http\Controllers\CourselearningpathwayalignmentassessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-pathway-alignment-assessments')
    ->name('sv.p737.')
    ->group(function () {
        Route::get('/', [CourselearningpathwayalignmentassessmentsController::class, 'index'])->name('index');
        Route::get('/create', [CourselearningpathwayalignmentassessmentsController::class, 'create'])->name('create');
        Route::post('/', [CourselearningpathwayalignmentassessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourselearningpathwayalignmentassessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourselearningpathwayalignmentassessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourselearningpathwayalignmentassessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourselearningpathwayalignmentassessmentsController::class, 'destroy'])->name('destroy');
    });
