<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeSlaReminders\Http\Controllers\DisputeSlaReminderController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-dispute-sla-reminders')->name('focus-zone-dispute-sla-reminders.')->group(function(){
 Route::get('/',[DisputeSlaReminderController::class,'index'])->name('index');
 Route::post('/generate',[DisputeSlaReminderController::class,'generate'])->name('generate');
 Route::put('/{reminder}',[DisputeSlaReminderController::class,'update'])->name('update');
});
