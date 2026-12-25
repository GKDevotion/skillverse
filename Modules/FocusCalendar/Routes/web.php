<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusCalendar\Http\Controllers\FocusCalendarController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-focus-calendar', [FocusCalendarController::class, 'index'])->name('focus-calendar.index');
});
