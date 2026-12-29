<?php

use App\Http\Controllers\CourseDiscussionModerationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-discussion-moderation-reviews')->name('sv.p482.')->group(function () {
    Route::get('/', [CourseDiscussionModerationReviewController::class, 'index'])->name('index');
    Route::get('/create', [CourseDiscussionModerationReviewController::class, 'create'])->name('create');
    Route::post('/', [CourseDiscussionModerationReviewController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [CourseDiscussionModerationReviewController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseDiscussionModerationReviewController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseDiscussionModerationReviewController::class, 'destroy'])->name('destroy');
});
