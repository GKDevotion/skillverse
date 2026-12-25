<?php

use Illuminate\Support\Facades\Route;
use Modules\DistractionTriggers\Http\Controllers\DistractionTriggerController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-distraction-triggers', [DistractionTriggerController::class, 'index'])->name('distraction-triggers.index');
    Route::post('/my-distraction-triggers', [DistractionTriggerController::class, 'store'])->name('distraction-triggers.store');
    Route::patch('/my-distraction-triggers/{trigger}/toggle', [DistractionTriggerController::class, 'toggle'])->name('distraction-triggers.toggle');
    Route::delete('/my-distraction-triggers/{trigger}', [DistractionTriggerController::class, 'destroy'])->name('distraction-triggers.destroy');
});
