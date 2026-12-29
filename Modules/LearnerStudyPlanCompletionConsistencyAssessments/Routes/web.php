<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerStudyPlanCompletionConsistencyAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learner-study-plan-completion-consistency-assessments')->name('sv.p734.')->group(function () {
    Route::get('/', [LearnerStudyPlanCompletionConsistencyAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerStudyPlanCompletionConsistencyAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerStudyPlanCompletionConsistencyAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerStudyPlanCompletionConsistencyAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerStudyPlanCompletionConsistencyAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerStudyPlanCompletionConsistencyAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerStudyPlanCompletionConsistencyAssessmentsController::class, 'destroy'])->name('destroy');
});
