<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeRetentionSchedule\Http\Controllers\RetentionScheduleController;
Route::middleware(['auth'])->prefix('my-focus-zone-dispute-retention-schedule')->name('focus-zone.dispute-retention-schedule.')->group(function(){
 Route::get('/',[RetentionScheduleController::class,'index'])->name('index');
});
