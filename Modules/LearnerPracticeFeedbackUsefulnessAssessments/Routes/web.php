<?php
use App\Http\Controllers\LearnerPracticeFeedbackUsefulnessAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-practice-feedback-usefulness-assessments')->name('learner-practice-feedback-usefulness-assessments.')->group(function(){
 Route::get('/',[LearnerPracticeFeedbackUsefulnessAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[LearnerPracticeFeedbackUsefulnessAssessmentsController::class,'create'])->name('create');
 Route::post('/',[LearnerPracticeFeedbackUsefulnessAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerPracticeFeedbackUsefulnessAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerPracticeFeedbackUsefulnessAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerPracticeFeedbackUsefulnessAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerPracticeFeedbackUsefulnessAssessmentsController::class,'destroy'])->name('destroy');
});
