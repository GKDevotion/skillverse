<?php

use App\Http\Controllers\LearningSessionFeedbackRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-feedback-records')
    ->name('sv.p521.')
    ->group(function () {
        Route::get('/', [LearningSessionFeedbackRecordController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionFeedbackRecordController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionFeedbackRecordController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearningSessionFeedbackRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionFeedbackRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionFeedbackRecordController::class, 'destroy'])->name('destroy');
    });
