<?php

use App\Http\Controllers\LearnerMilestoneRecognitionRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-milestone-recognition-records')
    ->name('sv.p493.')
    ->group(function () {
        Route::get('/', [LearnerMilestoneRecognitionRecordController::class, 'index'])->name('index');
        Route::get('/create', [LearnerMilestoneRecognitionRecordController::class, 'create'])->name('create');
        Route::post('/', [LearnerMilestoneRecognitionRecordController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerMilestoneRecognitionRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerMilestoneRecognitionRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerMilestoneRecognitionRecordController::class, 'destroy'])->name('destroy');
    });
