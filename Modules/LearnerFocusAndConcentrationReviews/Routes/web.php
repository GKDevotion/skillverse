<?php
use App\Http\Controllers\LearnerFocusAndConcentrationReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-focus-concentration-reviews')->name('sv.p556.')->group(function() {
 Route::get('/',[LearnerFocusAndConcentrationReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearnerFocusAndConcentrationReviewsController::class,'create'])->name('create');
 Route::post('/',[LearnerFocusAndConcentrationReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerFocusAndConcentrationReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerFocusAndConcentrationReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerFocusAndConcentrationReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerFocusAndConcentrationReviewsController::class,'destroy'])->name('destroy');
});
