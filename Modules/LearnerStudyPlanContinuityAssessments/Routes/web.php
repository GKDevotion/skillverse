<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerStudyPlanContinuityAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learner-study-plan-continuity-assessments')->name('sv.p714.')->group(function () {
    Route::get('/', [LearnerStudyPlanContinuityAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerStudyPlanContinuityAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerStudyPlanContinuityAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerStudyPlanContinuityAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerStudyPlanContinuityAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerStudyPlanContinuityAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerStudyPlanContinuityAssessmentsController::class, 'destroy'])->name('destroy');
});
