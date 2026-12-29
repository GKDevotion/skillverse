<?php
use App\Http\Controllers\CourseTopicUnderstandingReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-topic-understanding-reviews')->name('sv.p553.')->group(function() {
 Route::get('/',[CourseTopicUnderstandingReviewsController::class,'index'])->name('index');
 Route::get('/create',[CourseTopicUnderstandingReviewsController::class,'create'])->name('create');
 Route::post('/',[CourseTopicUnderstandingReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseTopicUnderstandingReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseTopicUnderstandingReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseTopicUnderstandingReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseTopicUnderstandingReviewsController::class,'destroy'])->name('destroy');
});
