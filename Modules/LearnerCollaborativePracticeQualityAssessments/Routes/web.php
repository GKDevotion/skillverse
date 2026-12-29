<?php

use App\Http\Controllers\LearnerCollaborativePracticeQualityAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-collaborative-practice-quality-assessments')
    ->name('sv.p769.')
    ->group(function () {
        Route::get('/', [LearnerCollaborativePracticeQualityAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerCollaborativePracticeQualityAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerCollaborativePracticeQualityAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerCollaborativePracticeQualityAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerCollaborativePracticeQualityAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerCollaborativePracticeQualityAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerCollaborativePracticeQualityAssessmentsController::class, 'destroy'])->name('destroy');
    });
