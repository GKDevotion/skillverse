<?php

use App\Http\Controllers\LearnerStudyScheduleEffectivenessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-study-schedule-effectiveness-reviews')
    ->name('sv.p664.')
    ->group(function () {
        Route::get('/', [LearnerStudyScheduleEffectivenessReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerStudyScheduleEffectivenessReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerStudyScheduleEffectivenessReviewsController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerStudyScheduleEffectivenessReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerStudyScheduleEffectivenessReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerStudyScheduleEffectivenessReviewsController::class, 'destroy'])->name('destroy');
    });
