<?php

use App\Http\Controllers\LearnerStudyEngagementAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-engagement-assessments')
    ->name('sv.p581.')
    ->group(function () {
        Route::get('/', [LearnerStudyEngagementAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyEngagementAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyEngagementAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerStudyEngagementAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyEngagementAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyEngagementAssessmentController::class, 'destroy'])->name('destroy');
    });
