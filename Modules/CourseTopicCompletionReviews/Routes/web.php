<?php
use App\Http\Controllers\CourseTopicCompletionReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-topic-completion-reviews')->name('sv.p563.')->group(function() {
 Route::get('/',[CourseTopicCompletionReviewsController::class,'index'])->name('index');
 Route::get('/create',[CourseTopicCompletionReviewsController::class,'create'])->name('create');
 Route::post('/',[CourseTopicCompletionReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseTopicCompletionReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseTopicCompletionReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseTopicCompletionReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseTopicCompletionReviewsController::class,'destroy'])->name('destroy');
});
