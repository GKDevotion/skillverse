<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerPracticeCompetencyProgressAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learner-practice-competency-progress-assessments')->name('sv.p709.')->group(function () {
    Route::get('/', [LearnerPracticeCompetencyProgressAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerPracticeCompetencyProgressAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerPracticeCompetencyProgressAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerPracticeCompetencyProgressAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerPracticeCompetencyProgressAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerPracticeCompetencyProgressAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerPracticeCompetencyProgressAssessmentsController::class, 'destroy'])->name('destroy');
});
