<?php
use App\Http\Controllers\LearnerPracticeCompletionRecordsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-practice-completion-records')->name('sv.p552.')->group(function() {
 Route::get('/',[LearnerPracticeCompletionRecordsController::class,'index'])->name('index');
 Route::get('/create',[LearnerPracticeCompletionRecordsController::class,'create'])->name('create');
 Route::post('/',[LearnerPracticeCompletionRecordsController::class,'store'])->name('store');
 Route::get('/{record}',[LearnerPracticeCompletionRecordsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearnerPracticeCompletionRecordsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearnerPracticeCompletionRecordsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearnerPracticeCompletionRecordsController::class,'destroy'])->name('destroy');
});
