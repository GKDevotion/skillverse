<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneClosureHandoffs\Http\Controllers\ClosureHandoffController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-closure-handoffs')->name('focus-zone.retention.milestone.closure-handoffs.')->group(function () {
    Route::get('/', [ClosureHandoffController::class, 'index'])->name('index');
    Route::post('/', [ClosureHandoffController::class, 'store'])->name('store');
    Route::patch('/{closureHandoff}', [ClosureHandoffController::class, 'update'])->name('update');
});
