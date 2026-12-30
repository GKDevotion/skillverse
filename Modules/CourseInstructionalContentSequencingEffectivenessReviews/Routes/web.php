<?php

use App\Http\Controllers\CourseInstructionalContentSequencingEffectivenessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-instructional-content-sequencing-effectiveness-reviews')->name('course-instructional-content-sequencing-effectiveness-reviews.')->group(function () {
    Route::get('/', [CourseInstructionalContentSequencingEffectivenessReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseInstructionalContentSequencingEffectivenessReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseInstructionalContentSequencingEffectivenessReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseInstructionalContentSequencingEffectivenessReviewsController::class, 'show'])->name('show');
});
