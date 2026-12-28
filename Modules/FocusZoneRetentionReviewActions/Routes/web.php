<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionReviewActions\Http\Controllers\RetentionReviewActionController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-review-actions')
    ->name('focus-zone-retention-review-actions.')->group(function () {
        Route::get('/', [RetentionReviewActionController::class, 'index'])->name('index');
        Route::post('/', [RetentionReviewActionController::class, 'store'])->name('store');
        Route::put('/{action}', [RetentionReviewActionController::class, 'update'])->name('update');
        Route::delete('/{action}', [RetentionReviewActionController::class, 'destroy'])->name('destroy');
    });
