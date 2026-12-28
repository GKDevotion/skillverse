<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionSustainmentEvidence\Http\Controllers\FocusZoneRetentionSustainmentEvidenceController as Controller;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-sustainment-evidence')
    ->name('focus-zone.retention.sustainment.evidence.')
    ->group(function () {
        Route::get('/', [Controller::class, 'index'])->name('index');
        Route::post('/', [Controller::class, 'store'])->name('store');
        Route::delete('/{id}', [Controller::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
