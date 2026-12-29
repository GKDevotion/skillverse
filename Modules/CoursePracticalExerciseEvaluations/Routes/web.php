<?php
use App\Http\Controllers\CoursePracticalExerciseEvaluationsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-practical-exercise-evaluations')->name('sv.p547.')->group(function() {
 Route::get('/',[CoursePracticalExerciseEvaluationsController::class,'index'])->name('index');
 Route::get('/create',[CoursePracticalExerciseEvaluationsController::class,'create'])->name('create');
 Route::post('/',[CoursePracticalExerciseEvaluationsController::class,'store'])->name('store');
 Route::get('/{record}',[CoursePracticalExerciseEvaluationsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[CoursePracticalExerciseEvaluationsController::class,'edit'])->name('edit');
 Route::put('/{record}',[CoursePracticalExerciseEvaluationsController::class,'update'])->name('update');
 Route::delete('/{record}',[CoursePracticalExerciseEvaluationsController::class,'destroy'])->name('destroy');
});
