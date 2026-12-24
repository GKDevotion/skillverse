<?php

use Illuminate\Support\Facades\Route;
use Modules\StudyNotes\Http\Controllers\StudyNoteController;

Route::middleware(['web', 'auth'])->prefix('my-study-notes')->name('study-notes.')->group(function () {
    Route::get('/', [StudyNoteController::class, 'index'])->name('index');
    Route::post('/', [StudyNoteController::class, 'store'])->name('store');
    Route::put('/{note}', [StudyNoteController::class, 'update'])->name('update');
    Route::delete('/{note}', [StudyNoteController::class, 'destroy'])->name('destroy');
});
