<?php

use App\Http\Controllers\LearnerStudyConsistencyAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-consistency-assessments')
    ->name('sv.p644.')
    ->group(function () {
        Route::get('/', [LearnerStudyConsistencyAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyConsistencyAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyConsistencyAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerStudyConsistencyAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyConsistencyAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyConsistencyAssessmentsController::class, 'destroy'])->name('destroy');
    });
