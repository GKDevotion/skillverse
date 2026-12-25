<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusRoutines\Http\Controllers\FocusRoutineController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-routines', [FocusRoutineController::class, 'index'])->name('focus-routines.index');
    Route::post('/my-focus-routines', [FocusRoutineController::class, 'store'])->name('focus-routines.store');
    Route::post('/my-focus-routines/{routine}/complete', [FocusRoutineController::class, 'complete'])->name('focus-routines.complete');
    Route::patch('/my-focus-routines/{routine}/toggle', [FocusRoutineController::class, 'toggle'])->name('focus-routines.toggle');
    Route::delete('/my-focus-routines/{routine}', [FocusRoutineController::class, 'destroy'])->name('focus-routines.destroy');
});
