<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneDecisions\Http\Controllers\RetentionMilestoneDecisionController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-decisions')->name('focus-zone.retention.milestone-decisions.')->group(function () {
    Route::get('/', [RetentionMilestoneDecisionController::class, 'index'])->name('index');
    Route::post('/', [RetentionMilestoneDecisionController::class, 'store'])->name('store');
    Route::put('/{decision}', [RetentionMilestoneDecisionController::class, 'update'])->whereNumber('decision')->name('update');
    Route::delete('/{decision}', [RetentionMilestoneDecisionController::class, 'destroy'])->whereNumber('decision')->name('destroy');
});
