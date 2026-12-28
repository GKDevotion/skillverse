<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionImprovementActionPlans\Http\Controllers\FocusZoneRetentionImprovementActionPlansController as Controller;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-improvement-action-plans')
    ->name('focus-zone.retention.improvement-action-plans.')
    ->group(function () {
        Route::get('/', [Controller::class, 'index'])->name('index');
        Route::post('/', [Controller::class, 'store'])->name('store');
        Route::delete('/{id}', [Controller::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
