<?php
use App\Http\Controllers\LearnerLearningExperienceSurveyController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-learning-experience-surveys')->name('sv.p515.')->group(function () {
 Route::get('/',[LearnerLearningExperienceSurveyController::class,'index'])->name('index');
 Route::get('/create',[LearnerLearningExperienceSurveyController::class,'create'])->name('create');
 Route::post('/',[LearnerLearningExperienceSurveyController::class,'store'])->name('store');
 Route::get('/{record}/edit',[LearnerLearningExperienceSurveyController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerLearningExperienceSurveyController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerLearningExperienceSurveyController::class,'destroy'])->name('destroy');
});
