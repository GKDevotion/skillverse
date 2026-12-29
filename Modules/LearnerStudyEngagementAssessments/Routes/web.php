<?php
use App\Http\Controllers\LearnerStudyEngagementAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-study-engagement-assessments')->name('sv.p634.')->group(function () {
    Route::get('/',[LearnerStudyEngagementAssessmentsController::class,'index'])->name('index');
    Route::get('/create',[LearnerStudyEngagementAssessmentsController::class,'create'])->name('create');
    Route::post('/',[LearnerStudyEngagementAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}',[LearnerStudyEngagementAssessmentsController::class,'show'])->name('show');
    Route::get('/{record}/edit',[LearnerStudyEngagementAssessmentsController::class,'edit'])->name('edit');
    Route::put('/{record}',[LearnerStudyEngagementAssessmentsController::class,'update'])->name('update');
    Route::delete('/{record}',[LearnerStudyEngagementAssessmentsController::class,'destroy'])->name('destroy');
});
