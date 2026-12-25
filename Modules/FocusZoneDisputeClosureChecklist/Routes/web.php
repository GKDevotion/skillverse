<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeClosureChecklist\Http\Controllers\DisputeClosureChecklistController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-zone-statement-disputes/{case}/closure-checklist', [DisputeClosureChecklistController::class, 'show'])
        ->whereNumber('case')->name('focus-zone.dispute-closure-checklist.show');
    Route::put('/my-focus-zone-statement-disputes/{case}/closure-checklist/{item}', [DisputeClosureChecklistController::class, 'update'])
        ->whereNumber('case')->whereNumber('item')->name('focus-zone.dispute-closure-checklist.update');
});
