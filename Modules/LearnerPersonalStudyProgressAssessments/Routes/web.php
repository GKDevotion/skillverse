<?php

use App\Http\Controllers\LearnerPersonalStudyProgressAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-personal-study-progress-assessments')
    ->name('sv.p771.')
    ->group(function () {
        Route::get('/', [LearnerPersonalStudyProgressAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPersonalStudyProgressAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerPersonalStudyProgressAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPersonalStudyProgressAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerPersonalStudyProgressAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPersonalStudyProgressAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPersonalStudyProgressAssessmentsController::class, 'destroy'])->name('destroy');
    });
