<?php
use App\Http\Controllers\LearnerStudyProgressReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-study-progress-reviews')->name('sv.p555.')->group(function() {
 Route::get('/',[LearnerStudyProgressReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearnerStudyProgressReviewsController::class,'create'])->name('create');
 Route::post('/',[LearnerStudyProgressReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerStudyProgressReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerStudyProgressReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerStudyProgressReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerStudyProgressReviewsController::class,'destroy'])->name('destroy');
});
