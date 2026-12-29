<?php
use App\Http\Controllers\CourseModuleCompetencyProgressAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-module-competency-progress-assessments')->name('course-module-competency-progress-assessments.')->group(function(){
 Route::get('/',[CourseModuleCompetencyProgressAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[CourseModuleCompetencyProgressAssessmentsController::class,'create'])->name('create');
 Route::post('/',[CourseModuleCompetencyProgressAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[CourseModuleCompetencyProgressAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CourseModuleCompetencyProgressAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CourseModuleCompetencyProgressAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[CourseModuleCompetencyProgressAssessmentsController::class,'destroy'])->name('destroy');
});
