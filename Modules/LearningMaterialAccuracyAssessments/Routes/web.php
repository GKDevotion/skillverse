<?php
use App\Http\Controllers\LearningMaterialAccuracyAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-material-accuracy-assessments')->name('sv.p558.')->group(function() {
 Route::get('/',[LearningMaterialAccuracyAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[LearningMaterialAccuracyAssessmentsController::class,'create'])->name('create');
 Route::post('/',[LearningMaterialAccuracyAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningMaterialAccuracyAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningMaterialAccuracyAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningMaterialAccuracyAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningMaterialAccuracyAssessmentsController::class,'destroy'])->name('destroy');
});
