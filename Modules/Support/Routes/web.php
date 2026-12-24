<?php

use Illuminate\Support\Facades\Route;
use Modules\Support\Http\Controllers\SupportController;
use Modules\Support\Http\Controllers\AdminSupportController;

Route::middleware('web')->group(function () {
    Route::get('/support', [SupportController::class, 'create'])->name('support.create');
    Route::post('/support', [SupportController::class, 'store'])->middleware('throttle:5,1')->name('support.store');
    Route::middleware(['auth'])->prefix('admin/support')->name('admin.support.')->group(function () {
        Route::get('/', [AdminSupportController::class, 'index'])->name('index');
        Route::patch('/{supportRequest}', [AdminSupportController::class, 'update'])->name('update');
    });
});
