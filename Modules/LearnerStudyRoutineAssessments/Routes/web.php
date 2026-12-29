<?php

use App\Http\Controllers\LearnerStudyRoutineAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-routine-assessments')
    ->name('sv.p591.')
    ->group(function () {
        Route::get('/', [LearnerStudyRoutineAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyRoutineAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyRoutineAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerStudyRoutineAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyRoutineAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyRoutineAssessmentController::class, 'destroy'])->name('destroy');
    });
