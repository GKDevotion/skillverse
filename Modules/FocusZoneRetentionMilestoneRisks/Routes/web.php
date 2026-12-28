<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneRisks\Http\Controllers\RetentionMilestoneRiskController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-risks')->name('focus-zone.retention.milestone-risks.')->group(function () {
    Route::get('/', [RetentionMilestoneRiskController::class, 'index'])->name('index');
    Route::post('/', [RetentionMilestoneRiskController::class, 'store'])->name('store');
    Route::put('/{risk}', [RetentionMilestoneRiskController::class, 'update'])->whereNumber('risk')->name('update');
    Route::delete('/{risk}', [RetentionMilestoneRiskController::class, 'destroy'])->whereNumber('risk')->name('destroy');
});
