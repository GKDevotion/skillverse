<?php
use App\Http\Controllers\CourseOutcomeAchievementReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-outcome-achievement-reviews')->name('sv.p510.')->group(function () {
 Route::get('/',[CourseOutcomeAchievementReviewController::class,'index'])->name('index');
 Route::get('/create',[CourseOutcomeAchievementReviewController::class,'create'])->name('create');
 Route::post('/',[CourseOutcomeAchievementReviewController::class,'store'])->name('store');
 Route::get('/{record}/edit',[CourseOutcomeAchievementReviewController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseOutcomeAchievementReviewController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseOutcomeAchievementReviewController::class,'destroy'])->name('destroy');
});
