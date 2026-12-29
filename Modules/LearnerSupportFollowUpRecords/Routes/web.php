<?php

use App\Http\Controllers\LearnerSupportFollowUpRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-support-follow-up-records')
    ->name('sv.p525.')
    ->group(function () {
        Route::get('/', [LearnerSupportFollowUpRecordController::class, 'index'])->name('index');
        Route::get('/create', [LearnerSupportFollowUpRecordController::class, 'create'])->name('create');
        Route::post('/', [LearnerSupportFollowUpRecordController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerSupportFollowUpRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerSupportFollowUpRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerSupportFollowUpRecordController::class, 'destroy'])->name('destroy');
    });
