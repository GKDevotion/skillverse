<?php
use App\Http\Controllers\LearnerIndependentStudyEffectivenessReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-independent-study-effectiveness-reviews')->name('learner-independent-study-effectiveness-reviews.')->group(function(){
 Route::get('/',[LearnerIndependentStudyEffectivenessReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearnerIndependentStudyEffectivenessReviewsController::class,'create'])->name('create');
 Route::post('/',[LearnerIndependentStudyEffectivenessReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerIndependentStudyEffectivenessReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerIndependentStudyEffectivenessReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerIndependentStudyEffectivenessReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerIndependentStudyEffectivenessReviewsController::class,'destroy'])->name('destroy');
});
