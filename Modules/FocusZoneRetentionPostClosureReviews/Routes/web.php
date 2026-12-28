<?php

use App\Http\Controllers\RetentionPostClosureReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-post-closure-reviews')
    ->name('focus-zone-retention-post-closure-reviews.')
    ->group(function () {
        Route::get('/', [RetentionPostClosureReviewController::class, 'index'])->name('index');
        Route::post('/', [RetentionPostClosureReviewController::class, 'store'])->name('store');
        Route::put('/{review}', [RetentionPostClosureReviewController::class, 'update'])->name('update');
        Route::delete('/{review}', [RetentionPostClosureReviewController::class, 'destroy'])->name('destroy');
    });
