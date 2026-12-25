<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusPreferences\Http\Controllers\FocusPreferenceController;

Route::middleware(['web', 'auth'])->prefix('my-focus-preferences')->name('focus-preferences.')->group(function () {
    Route::get('/', [FocusPreferenceController::class, 'edit'])->name('edit');
    Route::put('/', [FocusPreferenceController::class, 'update'])->name('update');
});
