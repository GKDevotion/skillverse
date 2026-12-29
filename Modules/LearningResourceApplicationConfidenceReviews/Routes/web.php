<?php
use App\Http\Controllers\LearningResourceApplicationConfidenceReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-resource-application-confidence-reviews')->name('learning-resource-application-confidence-reviews.')->group(function(){
 Route::get('/',[LearningResourceApplicationConfidenceReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearningResourceApplicationConfidenceReviewsController::class,'create'])->name('create');
 Route::post('/',[LearningResourceApplicationConfidenceReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningResourceApplicationConfidenceReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningResourceApplicationConfidenceReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningResourceApplicationConfidenceReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningResourceApplicationConfidenceReviewsController::class,'destroy'])->name('destroy');
});
