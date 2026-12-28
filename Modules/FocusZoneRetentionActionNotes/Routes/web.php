<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionActionNotes\Http\Controllers\RetentionActionNoteController;

Route::middleware(['auth'])->prefix('my-focus-zone-retention-action-notes')
    ->name('focus-zone-retention-action-notes.')->group(function () {
        Route::get('/', [RetentionActionNoteController::class, 'index'])->name('index');
        Route::post('/', [RetentionActionNoteController::class, 'store'])->name('store');
        Route::delete('/{note}', [RetentionActionNoteController::class, 'destroy'])->name('destroy');
    });
