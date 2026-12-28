<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionCloseout\Http\Controllers\RetentionActionCloseoutController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-action-closeout')
    ->name('focus-zone-retention-action-closeout.')->group(function () {
        Route::get('/', [RetentionActionCloseoutController::class, 'index'])->name('index');
    });
