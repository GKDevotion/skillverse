<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneClosureArchive\Http\Controllers\ClosureArchiveController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-closure-archive')->name('focus-zone.retention.milestone.closure-archive.')->group(function () {
    Route::get('/', [ClosureArchiveController::class, 'index'])->name('index');
    Route::post('/', [ClosureArchiveController::class, 'store'])->name('store');
    Route::patch('/{closureArchive}', [ClosureArchiveController::class, 'update'])->name('update');
});
