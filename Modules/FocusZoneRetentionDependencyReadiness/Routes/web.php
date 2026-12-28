<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionDependencyReadiness\Http\Controllers\RetentionDependencyReadinessController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-dependency-readiness')->name('focus-zone.retention-dependency-readiness.')->group(function () {
    Route::get('/', [RetentionDependencyReadinessController::class, 'index'])->name('index');
});
