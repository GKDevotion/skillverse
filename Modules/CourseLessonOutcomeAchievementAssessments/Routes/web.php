<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseLessonOutcomeAchievementAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('course-lesson-outcome-achievement-assessments')->name('sv.p703.')->group(function () {
    Route::get('/', [CourseLessonOutcomeAchievementAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [CourseLessonOutcomeAchievementAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [CourseLessonOutcomeAchievementAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseLessonOutcomeAchievementAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseLessonOutcomeAchievementAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseLessonOutcomeAchievementAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseLessonOutcomeAchievementAssessmentsController::class, 'destroy'])->name('destroy');
});
