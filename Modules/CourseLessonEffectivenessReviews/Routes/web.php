<?php

use App\Http\Controllers\CourseLessonEffectivenessReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-lesson-effectiveness-reviews')->name('sv.p573.')->group(function () {
    Route::get('/', [CourseLessonEffectivenessReviewController::class, 'index'])->name('index');
    Route::get('/create', [CourseLessonEffectivenessReviewController::class, 'create'])->name('create');
    Route::post('/', [CourseLessonEffectivenessReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [CourseLessonEffectivenessReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseLessonEffectivenessReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseLessonEffectivenessReviewController::class, 'destroy'])->name('destroy');
});
