<?php

use App\Http\Controllers\CourseInstructionClarityAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-instruction-clarity-assessments')
    ->name('sv.p577.')
    ->group(function () {
        Route::get('/', [CourseInstructionClarityAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseInstructionClarityAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseInstructionClarityAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseInstructionClarityAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseInstructionClarityAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseInstructionClarityAssessmentController::class, 'destroy'])->name('destroy');
    });
