<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningSessionLearnerSupportQualityAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learning-session-learner-support-quality-assessments')->name('sv.p725.')->group(function () {
    Route::get('/', [LearningSessionLearnerSupportQualityAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearningSessionLearnerSupportQualityAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearningSessionLearnerSupportQualityAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningSessionLearnerSupportQualityAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningSessionLearnerSupportQualityAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningSessionLearnerSupportQualityAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningSessionLearnerSupportQualityAssessmentsController::class, 'destroy'])->name('destroy');
});
