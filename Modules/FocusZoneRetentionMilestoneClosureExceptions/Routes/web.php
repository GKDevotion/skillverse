<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneClosureExceptions\Http\Controllers\ClosureExceptionController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-closure-exceptions')->name('focus-zone.retention.milestone.closure-exceptions.')->group(function () {
    Route::get('/', [ClosureExceptionController::class, 'index'])->name('index');
    Route::post('/', [ClosureExceptionController::class, 'store'])->name('store');
    Route::patch('/{closureException}', [ClosureExceptionController::class, 'update'])->name('update');
});
