<?php

use Illuminate\Support\Facades\Route;
use Modules\InstructorMessaging\Http\Controllers\InstructorMessagingController;

Route::middleware(['web', 'auth'])->prefix('instructor-messages')->name('instructor-messaging.')->group(function () {
    Route::get('/', [InstructorMessagingController::class, 'index'])->name('index');
    Route::post('/to/{instructorId}', [InstructorMessagingController::class, 'start'])->whereNumber('instructorId')->name('start');
    Route::get('/{conversation}', [InstructorMessagingController::class, 'show'])->whereNumber('conversation')->name('show');
    Route::post('/{conversation}/reply', [InstructorMessagingController::class, 'reply'])->whereNumber('conversation')->name('reply');
    Route::patch('/{conversation}/close', [InstructorMessagingController::class, 'close'])->whereNumber('conversation')->name('close');
});
