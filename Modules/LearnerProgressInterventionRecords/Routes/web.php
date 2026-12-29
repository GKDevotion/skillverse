<?php

use App\Http\Controllers\LearnerProgressInterventionRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-progress-intervention-records')
    ->name('sv.p532.')
    ->group(function () {
        Route::get('/', [LearnerProgressInterventionRecordController::class, 'index'])->name('index');
        Route::get('/create', [LearnerProgressInterventionRecordController::class, 'create'])->name('create');
        Route::post('/', [LearnerProgressInterventionRecordController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerProgressInterventionRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerProgressInterventionRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerProgressInterventionRecordController::class, 'destroy'])->name('destroy');
    });
