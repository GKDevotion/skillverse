<?php

use App\Http\Controllers\LearnerEngagementSurveyRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-engagement-survey-records')
    ->name('sv.p529.')
    ->group(function () {
        Route::get('/', [LearnerEngagementSurveyRecordController::class, 'index'])->name('index');
        Route::get('/create', [LearnerEngagementSurveyRecordController::class, 'create'])->name('create');
        Route::post('/', [LearnerEngagementSurveyRecordController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerEngagementSurveyRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerEngagementSurveyRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerEngagementSurveyRecordController::class, 'destroy'])->name('destroy');
    });
