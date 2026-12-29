<?php

use App\Http\Controllers\LearnerStudyRoutineEffectivenessAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-routine-effectiveness-assessments')
    ->name('sv.p654.')
    ->group(function () {
        Route::get('/', [LearnerStudyRoutineEffectivenessAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyRoutineEffectivenessAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyRoutineEffectivenessAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerStudyRoutineEffectivenessAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyRoutineEffectivenessAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyRoutineEffectivenessAssessmentsController::class, 'destroy'])->name('destroy');
    });
