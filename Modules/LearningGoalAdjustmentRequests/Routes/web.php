<?php

use App\Http\Controllers\LearningGoalAdjustmentRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-goal-adjustment-requests')
    ->name('sv.p494.')
    ->group(function () {
        Route::get('/', [LearningGoalAdjustmentRequestController::class, 'index'])->name('index');
        Route::get('/create', [LearningGoalAdjustmentRequestController::class, 'create'])->name('create');
        Route::post('/', [LearningGoalAdjustmentRequestController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningGoalAdjustmentRequestController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningGoalAdjustmentRequestController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningGoalAdjustmentRequestController::class, 'destroy'])->name('destroy');
    });
