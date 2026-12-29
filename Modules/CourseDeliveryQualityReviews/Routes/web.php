<?php
use App\Http\Controllers\CourseDeliveryQualityReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-delivery-quality-reviews')->name('sv.p507.')->group(function () {
 Route::get('/',[CourseDeliveryQualityReviewController::class,'index'])->name('index');
 Route::get('/create',[CourseDeliveryQualityReviewController::class,'create'])->name('create');
 Route::post('/',[CourseDeliveryQualityReviewController::class,'store'])->name('store');
 Route::get('/{record}/edit',[CourseDeliveryQualityReviewController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseDeliveryQualityReviewController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseDeliveryQualityReviewController::class,'destroy'])->name('destroy');
});
