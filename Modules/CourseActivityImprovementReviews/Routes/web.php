<?php

use App\Http\Controllers\CourseActivityImprovementReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-activity-improvement-reviews')->name('sv.p500.')->group(function () {
    Route::get('/', [CourseActivityImprovementReviewController::class, 'index'])->name('index');
    Route::get('/create', [CourseActivityImprovementReviewController::class, 'create'])->name('create');
    Route::post('/', [CourseActivityImprovementReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [CourseActivityImprovementReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseActivityImprovementReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseActivityImprovementReviewController::class, 'destroy'])->name('destroy');
});
