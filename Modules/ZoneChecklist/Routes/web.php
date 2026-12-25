<?php
use Illuminate\Support\Facades\Route;
use Modules\ZoneChecklist\Http\Controllers\ZoneChecklistController;
Route::middleware(['web', 'auth'])->prefix('my-zone-checklist')->name('zone-checklist.')->group(function () {
    Route::get('/', [ZoneChecklistController::class, 'index'])->name('index');
    Route::post('/items', [ZoneChecklistController::class, 'store'])->name('store');
    Route::post('/complete', [ZoneChecklistController::class, 'complete'])->name('complete');
    Route::patch('/items/{item}/toggle', [ZoneChecklistController::class, 'toggle'])->name('toggle');
    Route::delete('/items/{item}', [ZoneChecklistController::class, 'destroy'])->name('destroy');
});
