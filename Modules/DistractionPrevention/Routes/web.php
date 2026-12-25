<?php

use Illuminate\Support\Facades\Route;
use Modules\DistractionPrevention\Http\Controllers\DistractionPreventionController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-distraction-prevention', [DistractionPreventionController::class, 'index'])
        ->name('distraction-prevention.index');
});
