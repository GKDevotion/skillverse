<?php

use App\Http\Controllers\CourseCompletionReadinessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-completion-readiness-assessments')->name('sv.p485.')->group(function () {
    Route::get('/', [CourseCompletionReadinessAssessmentController::class, 'index'])->name('index');
    Route::get('/create', [CourseCompletionReadinessAssessmentController::class, 'create'])->name('create');
    Route::post('/', [CourseCompletionReadinessAssessmentController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [CourseCompletionReadinessAssessmentController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseCompletionReadinessAssessmentController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseCompletionReadinessAssessmentController::class, 'destroy'])->name('destroy');
});
