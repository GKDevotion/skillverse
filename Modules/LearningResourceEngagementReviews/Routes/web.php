<?php
use App\Http\Controllers\LearningResourceEngagementReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-resource-engagement-reviews')->name('sv.p561.')->group(function() {
 Route::get('/',[LearningResourceEngagementReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearningResourceEngagementReviewsController::class,'create'])->name('create');
 Route::post('/',[LearningResourceEngagementReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningResourceEngagementReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningResourceEngagementReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningResourceEngagementReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningResourceEngagementReviewsController::class,'destroy'])->name('destroy');
});
