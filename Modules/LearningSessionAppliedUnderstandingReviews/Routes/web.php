<?php
use App\Http\Controllers\LearningSessionAppliedUnderstandingReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-session-applied-understanding-reviews')->name('learning-session-applied-understanding-reviews.')->group(function(){
 Route::get('/',[LearningSessionAppliedUnderstandingReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearningSessionAppliedUnderstandingReviewsController::class,'create'])->name('create');
 Route::post('/',[LearningSessionAppliedUnderstandingReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningSessionAppliedUnderstandingReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningSessionAppliedUnderstandingReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningSessionAppliedUnderstandingReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningSessionAppliedUnderstandingReviewsController::class,'destroy'])->name('destroy');
});
