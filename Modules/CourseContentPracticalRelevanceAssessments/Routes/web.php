<?php
use App\Http\Controllers\CourseContentPracticalRelevanceAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-content-practical-relevance-assessments')->name('course-content-practical-relevance-assessments.')->group(function(){
 Route::get('/',[CourseContentPracticalRelevanceAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[CourseContentPracticalRelevanceAssessmentsController::class,'create'])->name('create');
 Route::post('/',[CourseContentPracticalRelevanceAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseContentPracticalRelevanceAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseContentPracticalRelevanceAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseContentPracticalRelevanceAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseContentPracticalRelevanceAssessmentsController::class,'destroy'])->name('destroy');
});
