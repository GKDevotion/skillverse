<?php
use App\Http\Controllers\CourseLearningResourceAccessibilityAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-learning-resource-accessibility-assessments')->name('course-learning-resource-accessibility-assessments.')->group(function () {
 Route::get('/',[CourseLearningResourceAccessibilityAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[CourseLearningResourceAccessibilityAssessmentsController::class,'create'])->name('create');
 Route::post('/',[CourseLearningResourceAccessibilityAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseLearningResourceAccessibilityAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseLearningResourceAccessibilityAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseLearningResourceAccessibilityAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseLearningResourceAccessibilityAssessmentsController::class,'destroy'])->name('destroy');
});
