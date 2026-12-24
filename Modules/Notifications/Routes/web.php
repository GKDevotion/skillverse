<?php

use Illuminate\Support\Facades\Route;
use Modules\Notifications\Http\Controllers\NotificationController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/my-notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/my-notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/my-notifications/preferences', [NotificationController::class, 'savePreferences'])
        ->name('notifications.preferences');
});
