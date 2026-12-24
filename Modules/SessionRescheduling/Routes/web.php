<?php
use Illuminate\Support\Facades\Route;
use Modules\SessionRescheduling\Http\Controllers\SessionRescheduleController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-reschedule-requests',[SessionRescheduleController::class,'index'])->name('session-reschedule.index');
    Route::post('/my-session-bookings/{booking}/reschedule',[SessionRescheduleController::class,'store'])->whereNumber('booking')->name('session-reschedule.store');
    Route::post('/instructor/reschedule-requests/{id}/respond',[SessionRescheduleController::class,'respond'])->whereNumber('id')->name('session-reschedule.respond');
});
