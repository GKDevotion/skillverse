<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningActivityParticipationExperienceReviewsController;

Route::middleware(['web', 'auth'])->prefix('learning-activity-participation-experience-reviews')->name('sv.p702.')->group(function () {
    Route::get('/', [LearningActivityParticipationExperienceReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningActivityParticipationExperienceReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningActivityParticipationExperienceReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningActivityParticipationExperienceReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningActivityParticipationExperienceReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningActivityParticipationExperienceReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningActivityParticipationExperienceReviewsController::class, 'destroy'])->name('destroy');
});
