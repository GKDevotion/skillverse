<?php

use Illuminate\Support\Facades\Route;
use Modules\InstructorSessionOperations\Http\Controllers\SessionOperationsController;

Route::middleware(['web', 'auth'])->prefix('session-bookings')->name('session-bookings.')->group(function () {
    Route::patch('/{booking}/cancel', [SessionOperationsController::class, 'learnerCancel'])->name('cancel');
    Route::patch('/{booking}/instructor-cancel', [SessionOperationsController::class, 'instructorCancel'])->name('instructor-cancel');
    Route::patch('/{booking}/complete', [SessionOperationsController::class, 'instructorComplete'])->name('complete');
    Route::patch('/{booking}/no-show', [SessionOperationsController::class, 'instructorNoShow'])->name('no-show');
});
