<?php
use App\Http\Controllers\LearnerStudyPlanEvaluationsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-study-plan-evaluations')->name('sv.p565.')->group(function() {
 Route::get('/',[LearnerStudyPlanEvaluationsController::class,'index'])->name('index');
 Route::get('/create',[LearnerStudyPlanEvaluationsController::class,'create'])->name('create');
 Route::post('/',[LearnerStudyPlanEvaluationsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerStudyPlanEvaluationsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerStudyPlanEvaluationsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerStudyPlanEvaluationsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerStudyPlanEvaluationsController::class,'destroy'])->name('destroy');
});
