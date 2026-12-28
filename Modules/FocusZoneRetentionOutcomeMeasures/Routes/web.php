<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionOutcomeMeasures\Http\Controllers\FocusZoneRetentionOutcomeMeasuresController as Controller;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-outcome-measures')
    ->name('focus-zone.retention.outcome-measures.')
    ->group(function () {
        Route::get('/', [Controller::class, 'index'])->name('index');
        Route::post('/', [Controller::class, 'store'])->name('store');
        Route::delete('/{id}', [Controller::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
