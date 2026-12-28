<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionImprovementLessons\Http\Controllers\FocusZoneRetentionImprovementLessonsController as Controller;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-improvement-lessons')
    ->name('focus-zone.retention.improvement-lessons.')
    ->group(function () {
        Route::get('/', [Controller::class, 'index'])->name('index');
        Route::post('/', [Controller::class, 'store'])->name('store');
        Route::delete('/{id}', [Controller::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
