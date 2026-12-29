<?php
use App\Http\Controllers\CourseAssessmentQualityReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-assessment-quality-reviews')->name('sv.p627.')->group(function () {
    Route::get('/',[CourseAssessmentQualityReviewsController::class,'index'])->name('index');
    Route::get('/create',[CourseAssessmentQualityReviewsController::class,'create'])->name('create');
    Route::post('/',[CourseAssessmentQualityReviewsController::class,'store'])->name('store');
    Route::get('/{record}',[CourseAssessmentQualityReviewsController::class,'show'])->name('show');
    Route::get('/{record}/edit',[CourseAssessmentQualityReviewsController::class,'edit'])->name('edit');
    Route::put('/{record}',[CourseAssessmentQualityReviewsController::class,'update'])->name('update');
    Route::delete('/{record}',[CourseAssessmentQualityReviewsController::class,'destroy'])->name('destroy');
});
