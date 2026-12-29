<?php
use App\Http\Controllers\LearningSessionConceptMasteryAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-session-concept-mastery-assessments')->name('learning-session-concept-mastery-assessments.')->group(function () {
 Route::get('/',[LearningSessionConceptMasteryAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[LearningSessionConceptMasteryAssessmentsController::class,'create'])->name('create');
 Route::post('/',[LearningSessionConceptMasteryAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningSessionConceptMasteryAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningSessionConceptMasteryAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningSessionConceptMasteryAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningSessionConceptMasteryAssessmentsController::class,'destroy'])->name('destroy');
});
