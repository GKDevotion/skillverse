<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusEnvironment\Http\Controllers\FocusEnvironmentController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-environment', [FocusEnvironmentController::class, 'index'])->name('focus-environment.index');
    Route::post('/my-focus-environment/items', [FocusEnvironmentController::class, 'store'])->name('focus-environment.items.store');
    Route::post('/my-focus-environment/check', [FocusEnvironmentController::class, 'saveCheck'])->name('focus-environment.check');
    Route::patch('/my-focus-environment/items/{item}/toggle', [FocusEnvironmentController::class, 'toggle'])->name('focus-environment.items.toggle');
    Route::delete('/my-focus-environment/items/{item}', [FocusEnvironmentController::class, 'destroy'])->name('focus-environment.items.destroy');
    Route::get('/my-focus-environment/history', [FocusEnvironmentController::class, 'history'])->name('focus-environment.history');
});
