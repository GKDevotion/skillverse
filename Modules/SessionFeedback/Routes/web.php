<?php

use Illuminate\Support\Facades\Route;
use Modules\SessionFeedback\Http\Controllers\SessionFeedbackController;

Route::middleware(['web', 'auth'])->prefix('my-session-feedback')->name('session-feedback.')->group(function () {
    Route::get('/', [SessionFeedbackController::class, 'index'])->name('index');
    Route::post('/{booking}', [SessionFeedbackController::class, 'store'])->name('store');
});
