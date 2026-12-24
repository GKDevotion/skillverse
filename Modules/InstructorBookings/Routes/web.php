<?php

use Illuminate\Support\Facades\Route;
use Modules\InstructorBookings\Http\Controllers\BookingController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/instructor-sessions', [BookingController::class, 'available'])->name('instructor-sessions.available');
    Route::post('/instructor-sessions/{slot}/book', [BookingController::class, 'store'])->name('instructor-sessions.book');
    Route::get('/my-session-bookings', [BookingController::class, 'mine'])->name('instructor-sessions.mine');
    Route::prefix('instructor/session-requests')->name('instructor.session-requests.')->group(function () {
        Route::get('/', [BookingController::class, 'instructorRequests'])->name('index');
        Route::patch('/{booking}', [BookingController::class, 'respond'])->name('respond');
    });
});
