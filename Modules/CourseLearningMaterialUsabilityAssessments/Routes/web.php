<?php
use App\Http\Controllers\CourseLearningMaterialUsabilityAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-learning-material-usability-assessments')->name('course-learning-material-usability-assessments.')->group(function () {
 Route::get('/',[CourseLearningMaterialUsabilityAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[CourseLearningMaterialUsabilityAssessmentsController::class,'create'])->name('create');
 Route::post('/',[CourseLearningMaterialUsabilityAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseLearningMaterialUsabilityAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseLearningMaterialUsabilityAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseLearningMaterialUsabilityAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseLearningMaterialUsabilityAssessmentsController::class,'destroy'])->name('destroy');
});
