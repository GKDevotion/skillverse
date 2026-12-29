<?php

use App\Http\Controllers\LearnerStudyProgressAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-study-progress-assessments')->name('sv.p614.')->group(function () {
    Route::get('/', [LearnerStudyProgressAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerStudyProgressAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerStudyProgressAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerStudyProgressAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerStudyProgressAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerStudyProgressAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerStudyProgressAssessmentsController::class, 'destroy'])->name('destroy');
});
