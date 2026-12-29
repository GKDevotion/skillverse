<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseAssessmentRevisionImpactAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('course-assessment-revision-impact-assessments')->name('sv.p727.')->group(function () {
    Route::get('/', [CourseAssessmentRevisionImpactAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [CourseAssessmentRevisionImpactAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [CourseAssessmentRevisionImpactAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseAssessmentRevisionImpactAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseAssessmentRevisionImpactAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseAssessmentRevisionImpactAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseAssessmentRevisionImpactAssessmentsController::class, 'destroy'])->name('destroy');
});
