<?php
use Illuminate\Support\Facades\Route;
use Modules\InstructorCalendar\Http\Controllers\InstructorCalendarController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/instructor/calendar', [InstructorCalendarController::class, 'index'])->name('instructor.calendar');
});
