<?php
use App\Http\Controllers\LearningActivityOutcomeReviewController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-activity-outcome-reviews')->name('sv.p514.')->group(function () {
 Route::get('/',[LearningActivityOutcomeReviewController::class,'index'])->name('index');
 Route::get('/create',[LearningActivityOutcomeReviewController::class,'create'])->name('create');
 Route::post('/',[LearningActivityOutcomeReviewController::class,'store'])->name('store');
 Route::get('/{record}/edit',[LearningActivityOutcomeReviewController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningActivityOutcomeReviewController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningActivityOutcomeReviewController::class,'destroy'])->name('destroy');
});
