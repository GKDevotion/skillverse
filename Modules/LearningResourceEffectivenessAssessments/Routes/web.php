<?php

use App\Http\Controllers\LearningResourceEffectivenessAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-resource-effectiveness-assessments')->name('sv.p608.')->group(function () {
    Route::get('/', [LearningResourceEffectivenessAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourceEffectivenessAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearningResourceEffectivenessAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningResourceEffectivenessAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningResourceEffectivenessAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningResourceEffectivenessAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningResourceEffectivenessAssessmentsController::class, 'destroy'])->name('destroy');
});
