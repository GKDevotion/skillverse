<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionReviewCompletion\Http\Controllers\RetentionReviewCompletionController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-review-completion')
    ->name('focus-zone.retention-review-completion.')
    ->group(function () {
        Route::get('/', [RetentionReviewCompletionController::class, 'index'])->name('index');
        Route::post('/', [RetentionReviewCompletionController::class, 'store'])->name('store');
    });
