<?php
use App\Http\Controllers\CourseLearningMilestoneReadinessReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-learning-milestone-readiness-reviews')->name('course-learning-milestone-readiness-reviews.')->group(function(){
 Route::get('/',[CourseLearningMilestoneReadinessReviewsController::class,'index'])->name('index');
 Route::get('/create',[CourseLearningMilestoneReadinessReviewsController::class,'create'])->name('create');
 Route::post('/',[CourseLearningMilestoneReadinessReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseLearningMilestoneReadinessReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseLearningMilestoneReadinessReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseLearningMilestoneReadinessReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseLearningMilestoneReadinessReviewsController::class,'destroy'])->name('destroy');
});
