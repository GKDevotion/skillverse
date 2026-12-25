<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusReflections\Http\Controllers\FocusReflectionController;

Route::middleware(['web', 'auth'])->prefix('my-focus-reflections')->name('focus-reflections.')->group(function () {
    Route::get('/', [FocusReflectionController::class, 'index'])->name('index');
    Route::post('/sessions/{session}', [FocusReflectionController::class, 'store'])->whereNumber('session')->middleware('throttle:20,1')->name('store');
});
