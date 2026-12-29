<?php
use App\Http\Controllers\LearnerPracticeImprovementProgressReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-practice-improvement-progress-reviews')->name('learner-practice-improvement-progress-reviews.')->group(function () {
 Route::get('/',[LearnerPracticeImprovementProgressReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearnerPracticeImprovementProgressReviewsController::class,'create'])->name('create');
 Route::post('/',[LearnerPracticeImprovementProgressReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerPracticeImprovementProgressReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerPracticeImprovementProgressReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerPracticeImprovementProgressReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerPracticeImprovementProgressReviewsController::class,'destroy'])->name('destroy');
});
