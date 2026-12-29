<?php
use App\Http\Controllers\LearnerConceptExplanationClarityReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-concept-explanation-clarity-reviews')->name('learner-concept-explanation-clarity-reviews.')->group(function () {
 Route::get('/',[LearnerConceptExplanationClarityReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearnerConceptExplanationClarityReviewsController::class,'create'])->name('create');
 Route::post('/',[LearnerConceptExplanationClarityReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerConceptExplanationClarityReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerConceptExplanationClarityReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerConceptExplanationClarityReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerConceptExplanationClarityReviewsController::class,'destroy'])->name('destroy');
});
