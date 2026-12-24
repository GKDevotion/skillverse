<?php
use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\AdminDashboardController;
Route::middleware(['web', 'auth'])->prefix('admin')->name('admin.module.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/platform-settings', [AdminDashboardController::class, 'settings'])->name('settings');
    Route::post('/platform-settings', [AdminDashboardController::class, 'saveSettings'])->name('settings.save');
});
