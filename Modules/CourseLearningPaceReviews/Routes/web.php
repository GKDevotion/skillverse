<?php
use App\Http\Controllers\CourseLearningPaceReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-learning-pace-reviews')->name('sv.p550.')->group(function() {
 Route::get('/',[CourseLearningPaceReviewsController::class,'index'])->name('index');
 Route::get('/create',[CourseLearningPaceReviewsController::class,'create'])->name('create');
 Route::post('/',[CourseLearningPaceReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseLearningPaceReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseLearningPaceReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseLearningPaceReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseLearningPaceReviewsController::class,'destroy'])->name('destroy');
});
