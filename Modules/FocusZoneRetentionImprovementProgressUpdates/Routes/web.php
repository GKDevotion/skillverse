<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionImprovementProgressUpdates\Http\Controllers\FocusZoneRetentionImprovementProgressUpdatesController as Controller;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-improvement-progress-updates')
    ->name('focus-zone.retention.improvement-progress-updates.')
    ->group(function () {
        Route::get('/', [Controller::class, 'index'])->name('index');
        Route::post('/', [Controller::class, 'store'])->name('store');
        Route::delete('/{id}', [Controller::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
