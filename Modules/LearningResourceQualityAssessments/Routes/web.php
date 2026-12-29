<?php

use App\Http\Controllers\LearningResourceQualityAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-resource-quality-assessments')->name('sv.p575.')->group(function () {
    Route::get('/', [LearningResourceQualityAssessmentController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourceQualityAssessmentController::class, 'create'])->name('create');
    Route::post('/', [LearningResourceQualityAssessmentController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearningResourceQualityAssessmentController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningResourceQualityAssessmentController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningResourceQualityAssessmentController::class, 'destroy'])->name('destroy');
});
