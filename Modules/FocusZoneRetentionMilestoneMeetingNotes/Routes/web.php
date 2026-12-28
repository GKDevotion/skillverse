<?php
use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionMilestoneMeetingNotes\Http\Controllers\FocusZoneRetentionMilestoneMeetingNotesController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-milestone-meeting-notes')->name('my-focus-zone-retention-milestone-meeting-notes.')->group(function () {
    Route::get('/', [FocusZoneRetentionMilestoneMeetingNotesController::class, 'index'])->name('index');
    Route::post('/', [FocusZoneRetentionMilestoneMeetingNotesController::class, 'store'])->name('store');
    Route::delete('/{id}', [FocusZoneRetentionMilestoneMeetingNotesController::class, 'destroy'])->whereNumber('id')->name('destroy');
});
