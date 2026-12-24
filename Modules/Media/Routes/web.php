<?php

use Illuminate\Support\Facades\Route;
use Modules\Media\Http\Controllers\MediaLibraryController;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:Admin|Super Admin'])->group(function () {
    Route::get('/media', [MediaLibraryController::class, 'index'])->name('media.index');
    Route::post('/media', [MediaLibraryController::class, 'store'])->name('media.store');
    Route::delete('/media/{media}', [MediaLibraryController::class, 'destroy'])->name('media.destroy');
});
