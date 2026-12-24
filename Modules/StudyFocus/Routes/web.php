<?php

use Illuminate\Support\Facades\Route;
use Modules\StudyFocus\Http\Controllers\StudyFocusController;

Route::middleware(['web', 'auth'])->prefix('study-focus')->name('study-focus.')->group(function () {
    Route::get('/', [StudyFocusController::class, 'index'])->name('index');
    Route::post('/', [StudyFocusController::class, 'store'])->middleware('throttle:20,1')->name('store');
});
