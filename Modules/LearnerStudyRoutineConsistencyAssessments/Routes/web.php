<?php
use App\Http\Controllers\LearnerStudyRoutineConsistencyAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-study-routine-consistency-assessments')->name('learner-study-routine-consistency-assessments.')->group(function () {
 Route::get('/',[LearnerStudyRoutineConsistencyAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[LearnerStudyRoutineConsistencyAssessmentsController::class,'create'])->name('create');
 Route::post('/',[LearnerStudyRoutineConsistencyAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerStudyRoutineConsistencyAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerStudyRoutineConsistencyAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerStudyRoutineConsistencyAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerStudyRoutineConsistencyAssessmentsController::class,'destroy'])->name('destroy');
});
