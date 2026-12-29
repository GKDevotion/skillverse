<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningResourceTaskRelevanceAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learning-resource-task-relevance-assessments')->name('sv.p708.')->group(function () {
    Route::get('/', [LearningResourceTaskRelevanceAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourceTaskRelevanceAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearningResourceTaskRelevanceAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningResourceTaskRelevanceAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningResourceTaskRelevanceAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningResourceTaskRelevanceAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningResourceTaskRelevanceAssessmentsController::class, 'destroy'])->name('destroy');
});
