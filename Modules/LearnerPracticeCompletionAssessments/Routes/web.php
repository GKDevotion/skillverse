<?php
use App\Http\Controllers\LearnerPracticeCompletionAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-practice-completion-assessments')->name('sv.p619.')->group(function () {
    Route::get('/', [LearnerPracticeCompletionAssessmentsController::class,'index'])->name('index');
    Route::get('/create', [LearnerPracticeCompletionAssessmentsController::class,'create'])->name('create');
    Route::post('/', [LearnerPracticeCompletionAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}', [LearnerPracticeCompletionAssessmentsController::class,'show'])->name('show');
    Route::get('/{record}/edit', [LearnerPracticeCompletionAssessmentsController::class,'edit'])->name('edit');
    Route::put('/{record}', [LearnerPracticeCompletionAssessmentsController::class,'update'])->name('update');
    Route::delete('/{record}', [LearnerPracticeCompletionAssessmentsController::class,'destroy'])->name('destroy');
});
