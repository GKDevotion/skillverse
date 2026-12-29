<?php

use App\Http\Controllers\LearningActivityQualityAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-activity-quality-assessments')->name('sv.p612.')->group(function () {
    Route::get('/', [LearningActivityQualityAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearningActivityQualityAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearningActivityQualityAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningActivityQualityAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningActivityQualityAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningActivityQualityAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningActivityQualityAssessmentsController::class, 'destroy'])->name('destroy');
});
