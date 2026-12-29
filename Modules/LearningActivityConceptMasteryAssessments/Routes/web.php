<?php

use App\Http\Controllers\LearningActivityConceptMasteryAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-concept-mastery-assessments')
    ->name('sv.p762.')
    ->group(function () {
        Route::get('/', [LearningActivityConceptMasteryAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityConceptMasteryAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityConceptMasteryAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityConceptMasteryAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningActivityConceptMasteryAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityConceptMasteryAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityConceptMasteryAssessmentsController::class, 'destroy'])->name('destroy');
    });
