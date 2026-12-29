<?php
use App\Http\Controllers\CourseLessonEngagementReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-lesson-engagement-reviews')->name('sv.p620.')->group(function () {
    Route::get('/', [CourseLessonEngagementReviewsController::class,'index'])->name('index');
    Route::get('/create', [CourseLessonEngagementReviewsController::class,'create'])->name('create');
    Route::post('/', [CourseLessonEngagementReviewsController::class,'store'])->name('store');
    Route::get('/{record}', [CourseLessonEngagementReviewsController::class,'show'])->name('show');
    Route::get('/{record}/edit', [CourseLessonEngagementReviewsController::class,'edit'])->name('edit');
    Route::put('/{record}', [CourseLessonEngagementReviewsController::class,'update'])->name('update');
    Route::delete('/{record}', [CourseLessonEngagementReviewsController::class,'destroy'])->name('destroy');
});
