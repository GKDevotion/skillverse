<?php
use App\Http\Controllers\LearningActivityPracticalSkillConfidenceReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-activity-practical-skill-confidence-reviews')->name('learning-activity-practical-skill-confidence-reviews.')->group(function () {
 Route::get('/',[LearningActivityPracticalSkillConfidenceReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearningActivityPracticalSkillConfidenceReviewsController::class,'create'])->name('create');
 Route::post('/',[LearningActivityPracticalSkillConfidenceReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningActivityPracticalSkillConfidenceReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningActivityPracticalSkillConfidenceReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningActivityPracticalSkillConfidenceReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningActivityPracticalSkillConfidenceReviewsController::class,'destroy'])->name('destroy');
});
