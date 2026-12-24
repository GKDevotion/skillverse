<?php
use Illuminate\Support\Facades\Route;
use Modules\Communications\Http\Controllers\NotificationPreferenceController;
Route::middleware(['web','auth'])->group(function(){
 Route::get('/notification-preferences',[NotificationPreferenceController::class,'edit'])->name('notifications.preferences.edit');
 Route::put('/notification-preferences',[NotificationPreferenceController::class,'update'])->name('notifications.preferences.update');
});
