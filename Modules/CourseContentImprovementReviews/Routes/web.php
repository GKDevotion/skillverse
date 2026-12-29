<?php
use App\Http\Controllers\CourseContentImprovementReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-content-improvement-reviews')->name('sv.p513.')->group(function () {
 Route::get('/',[CourseContentImprovementReviewController::class,'index'])->name('index');
 Route::get('/create',[CourseContentImprovementReviewController::class,'create'])->name('create');
 Route::post('/',[CourseContentImprovementReviewController::class,'store'])->name('store');
 Route::get('/{record}/edit',[CourseContentImprovementReviewController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseContentImprovementReviewController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseContentImprovementReviewController::class,'destroy'])->name('destroy');
});
