<?php
use App\Http\Controllers\LearningContentClarityAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-content-clarity-assessments')->name('sv.p548.')->group(function() {
 Route::get('/',[LearningContentClarityAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[LearningContentClarityAssessmentsController::class,'create'])->name('create');
 Route::post('/',[LearningContentClarityAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningContentClarityAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningContentClarityAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningContentClarityAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningContentClarityAssessmentsController::class,'destroy'])->name('destroy');
});
