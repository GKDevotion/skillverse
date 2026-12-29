<?php
use App\Http\Controllers\LearningSessionOutcomeAssessmentsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-session-outcome-assessments')->name('sv.p625.')->group(function () {
    Route::get('/', [LearningSessionOutcomeAssessmentsController::class,'index'])->name('index');
    Route::get('/create', [LearningSessionOutcomeAssessmentsController::class,'create'])->name('create');
    Route::post('/', [LearningSessionOutcomeAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}', [LearningSessionOutcomeAssessmentsController::class,'show'])->name('show');
    Route::get('/{record}/edit', [LearningSessionOutcomeAssessmentsController::class,'edit'])->name('edit');
    Route::put('/{record}', [LearningSessionOutcomeAssessmentsController::class,'update'])->name('update');
    Route::delete('/{record}', [LearningSessionOutcomeAssessmentsController::class,'destroy'])->name('destroy');
});
