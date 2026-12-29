<?php

use App\Http\Controllers\CourseContentConsistencyReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-content-consistency-reviews')->name('sv.p607.')->group(function () {
    Route::get('/', [CourseContentConsistencyReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseContentConsistencyReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseContentConsistencyReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseContentConsistencyReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseContentConsistencyReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseContentConsistencyReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseContentConsistencyReviewsController::class, 'destroy'])->name('destroy');
});
