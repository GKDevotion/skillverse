<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionSustainmentReviews\Http\Controllers\FocusZoneRetentionSustainmentReviewsController as Controller;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-sustainment-reviews')
    ->name('focus-zone.retention.sustainment.reviews.')
    ->group(function () {
        Route::get('/', [Controller::class, 'index'])->name('index');
        Route::post('/', [Controller::class, 'store'])->name('store');
        Route::delete('/{id}', [Controller::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
