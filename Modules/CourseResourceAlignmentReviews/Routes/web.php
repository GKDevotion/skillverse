<?php

use App\Http\Controllers\CourseResourceAlignmentReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-resource-alignment-reviews')->name('sv.p613.')->group(function () {
    Route::get('/', [CourseResourceAlignmentReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseResourceAlignmentReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseResourceAlignmentReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseResourceAlignmentReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseResourceAlignmentReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseResourceAlignmentReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseResourceAlignmentReviewsController::class, 'destroy'])->name('destroy');
});
