<?php

use App\Http\Controllers\CourseResourceAlignmentAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-resource-alignment-assessments')->name('sv.p570.')->group(function () {
    Route::get('/', [CourseResourceAlignmentAssessmentController::class, 'index'])->name('index');
    Route::get('/create', [CourseResourceAlignmentAssessmentController::class, 'create'])->name('create');
    Route::post('/', [CourseResourceAlignmentAssessmentController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [CourseResourceAlignmentAssessmentController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseResourceAlignmentAssessmentController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseResourceAlignmentAssessmentController::class, 'destroy'])->name('destroy');
});
