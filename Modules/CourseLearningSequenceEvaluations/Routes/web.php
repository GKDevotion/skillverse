<?php
use App\Http\Controllers\CourseLearningSequenceEvaluationsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-learning-sequence-evaluations')->name('sv.p557.')->group(function() {
 Route::get('/',[CourseLearningSequenceEvaluationsController::class,'index'])->name('index');
 Route::get('/create',[CourseLearningSequenceEvaluationsController::class,'create'])->name('create');
 Route::post('/',[CourseLearningSequenceEvaluationsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseLearningSequenceEvaluationsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseLearningSequenceEvaluationsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseLearningSequenceEvaluationsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseLearningSequenceEvaluationsController::class,'destroy'])->name('destroy');
});
