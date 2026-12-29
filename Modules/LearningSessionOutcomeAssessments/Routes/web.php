<?php

use App\Http\Controllers\LearningSessionOutcomeAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-session-outcome-assessments')->name('sv.p572.')->group(function () {
    Route::get('/', [LearningSessionOutcomeAssessmentController::class, 'index'])->name('index');
    Route::get('/create', [LearningSessionOutcomeAssessmentController::class, 'create'])->name('create');
    Route::post('/', [LearningSessionOutcomeAssessmentController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [LearningSessionOutcomeAssessmentController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningSessionOutcomeAssessmentController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningSessionOutcomeAssessmentController::class, 'destroy'])->name('destroy');
});
