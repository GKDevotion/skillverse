<?php
use App\Http\Controllers\LearnerPracticeQualityAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-practice-quality-assessments')->name('sv.p562.')->group(function() {
 Route::get('/',[LearnerPracticeQualityAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[LearnerPracticeQualityAssessmentsController::class,'create'])->name('create');
 Route::post('/',[LearnerPracticeQualityAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerPracticeQualityAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerPracticeQualityAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerPracticeQualityAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerPracticeQualityAssessmentsController::class,'destroy'])->name('destroy');
});
