<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseLessonCompetencyAchievementReviewsController;

Route::middleware(['web', 'auth'])->prefix('course-lesson-competency-achievement-reviews')->name('sv.p713.')->group(function () {
    Route::get('/', [CourseLessonCompetencyAchievementReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseLessonCompetencyAchievementReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseLessonCompetencyAchievementReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseLessonCompetencyAchievementReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseLessonCompetencyAchievementReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseLessonCompetencyAchievementReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseLessonCompetencyAchievementReviewsController::class, 'destroy'])->name('destroy');
});
