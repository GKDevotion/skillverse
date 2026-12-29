<?php
use App\Http\Controllers\LearnerIndependentStudyReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-independent-study-reviews')->name('sv.p546.')->group(function() {
 Route::get('/',[LearnerIndependentStudyReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearnerIndependentStudyReviewsController::class,'create'])->name('create');
 Route::post('/',[LearnerIndependentStudyReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerIndependentStudyReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerIndependentStudyReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerIndependentStudyReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerIndependentStudyReviewsController::class,'destroy'])->name('destroy');
});
