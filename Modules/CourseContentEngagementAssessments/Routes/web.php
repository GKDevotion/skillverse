<?php

use App\Http\Controllers\CourseContentEngagementAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-content-engagement-assessments')->name('sv.p567.')->group(function () {
    Route::get('/', [CourseContentEngagementAssessmentController::class, 'index'])->name('index');
    Route::get('/create', [CourseContentEngagementAssessmentController::class, 'create'])->name('create');
    Route::post('/', [CourseContentEngagementAssessmentController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [CourseContentEngagementAssessmentController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseContentEngagementAssessmentController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseContentEngagementAssessmentController::class, 'destroy'])->name('destroy');
});
