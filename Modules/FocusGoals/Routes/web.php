<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusGoals\Http\Controllers\FocusGoalController;

Route::middleware(['web', 'auth'])->prefix('my-focus-goals')->name('focus-goals.')->group(function () {
    Route::get('/', [FocusGoalController::class, 'index'])->name('index');
    Route::post('/', [FocusGoalController::class, 'store'])->name('store');
    Route::patch('/{goal}', [FocusGoalController::class, 'update'])->name('update');
    Route::delete('/{goal}', [FocusGoalController::class, 'destroy'])->name('destroy');
});
