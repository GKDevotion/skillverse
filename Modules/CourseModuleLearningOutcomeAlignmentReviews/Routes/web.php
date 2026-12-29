<?php
use App\Http\Controllers\CourseModuleLearningOutcomeAlignmentReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-module-learning-outcome-alignment-reviews')->name('course-module-learning-outcome-alignment-reviews.')->group(function () {
 Route::get('/',[CourseModuleLearningOutcomeAlignmentReviewsController::class,'index'])->name('index');
 Route::get('/create',[CourseModuleLearningOutcomeAlignmentReviewsController::class,'create'])->name('create');
 Route::post('/',[CourseModuleLearningOutcomeAlignmentReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseModuleLearningOutcomeAlignmentReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseModuleLearningOutcomeAlignmentReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseModuleLearningOutcomeAlignmentReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseModuleLearningOutcomeAlignmentReviewsController::class,'destroy'])->name('destroy');
});
