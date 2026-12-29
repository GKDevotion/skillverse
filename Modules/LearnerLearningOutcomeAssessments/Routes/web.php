<?php
use App\Http\Controllers\LearnerLearningOutcomeAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-learning-outcome-assessments')->name('sv.p626.')->group(function () {
    Route::get('/',[LearnerLearningOutcomeAssessmentsController::class,'index'])->name('index');
    Route::get('/create',[LearnerLearningOutcomeAssessmentsController::class,'create'])->name('create');
    Route::post('/',[LearnerLearningOutcomeAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}',[LearnerLearningOutcomeAssessmentsController::class,'show'])->name('show');
    Route::get('/{record}/edit',[LearnerLearningOutcomeAssessmentsController::class,'edit'])->name('edit');
    Route::put('/{record}',[LearnerLearningOutcomeAssessmentsController::class,'update'])->name('update');
    Route::delete('/{record}',[LearnerLearningOutcomeAssessmentsController::class,'destroy'])->name('destroy');
});
