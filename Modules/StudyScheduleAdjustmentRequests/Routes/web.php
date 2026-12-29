<?php

use App\Http\Controllers\StudyScheduleAdjustmentRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('study-schedule-adjustment-requests')
    ->name('sv.p487.')
    ->group(function () {
        Route::get('/', [StudyScheduleAdjustmentRequestController::class, 'index'])->name('index');
        Route::get('/create', [StudyScheduleAdjustmentRequestController::class, 'create'])->name('create');
        Route::post('/', [StudyScheduleAdjustmentRequestController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [StudyScheduleAdjustmentRequestController::class, 'edit'])->name('edit');
        Route::put('/{record}', [StudyScheduleAdjustmentRequestController::class, 'update'])->name('update');
        Route::delete('/{record}', [StudyScheduleAdjustmentRequestController::class, 'destroy'])->name('destroy');
    });
