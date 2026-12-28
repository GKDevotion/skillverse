<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneClosureOutcomes\Http\Controllers\ClosureOutcomesController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-closure-outcomes')->name('focus-zone.retention.milestone.closure-outcomes.')->group(function () {
    Route::get('/', [ClosureOutcomesController::class, 'index'])->name('index');
    Route::get('/export', [ClosureOutcomesController::class, 'export'])->name('export');
});
