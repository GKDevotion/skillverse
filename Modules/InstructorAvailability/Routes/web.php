<?php

use Illuminate\Support\Facades\Route;
use Modules\InstructorAvailability\Http\Controllers\AvailabilityController;

Route::middleware(['web', 'auth'])->prefix('instructor/availability')->name('instructor.availability.')->group(function () {
    Route::get('/', [AvailabilityController::class, 'index'])->name('index');
    Route::post('/', [AvailabilityController::class, 'store'])->name('store');
    Route::delete('/{slot}', [AvailabilityController::class, 'destroy'])->name('destroy');
});
