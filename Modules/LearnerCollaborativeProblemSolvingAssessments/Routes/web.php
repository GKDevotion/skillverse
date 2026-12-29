<?php
use App\Http\Controllers\LearnerCollaborativeProblemSolvingAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-collaborative-problem-solving-assessments')->name('learner-collaborative-problem-solving-assessments.')->group(function () {
 Route::get('/',[LearnerCollaborativeProblemSolvingAssessmentsController::class,'index'])->name('index');
 Route::get('/create',[LearnerCollaborativeProblemSolvingAssessmentsController::class,'create'])->name('create');
 Route::post('/',[LearnerCollaborativeProblemSolvingAssessmentsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerCollaborativeProblemSolvingAssessmentsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerCollaborativeProblemSolvingAssessmentsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerCollaborativeProblemSolvingAssessmentsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerCollaborativeProblemSolvingAssessmentsController::class,'destroy'])->name('destroy');
});
