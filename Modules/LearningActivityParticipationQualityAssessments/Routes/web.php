<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningActivityParticipationQualityAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learning-activity-participation-quality-assessments')->name('sv.p732.')->group(function () {
    Route::get('/', [LearningActivityParticipationQualityAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearningActivityParticipationQualityAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearningActivityParticipationQualityAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningActivityParticipationQualityAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningActivityParticipationQualityAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningActivityParticipationQualityAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningActivityParticipationQualityAssessmentsController::class, 'destroy'])->name('destroy');
});
