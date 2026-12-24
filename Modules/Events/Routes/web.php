<?php

use Illuminate\Support\Facades\Route;
use Modules\Events\Http\Controllers\EventController;

Route::middleware(['web'])->group(function () {
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');
    Route::middleware(['auth'])->group(function () {
        Route::post('/events/{event:slug}/register', [EventController::class, 'register'])
            ->middleware('throttle:10,1')->name('events.register');
        Route::get('/my-events', [EventController::class, 'myEvents'])->name('events.mine');
        Route::get('/events/{event:slug}/join', [EventController::class, 'join'])
            ->middleware('throttle:20,1')->name('events.join');
    });
});
