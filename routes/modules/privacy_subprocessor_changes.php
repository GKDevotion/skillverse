<?php

use App\Http\Controllers\PrivacySubprocessorChangesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-subprocessor-changes')->name('privacy_subprocessor_changes.')->group(function () {
    Route::get('/', [PrivacySubprocessorChangesController::class, 'index'])->name('index');
    Route::get('/create', [PrivacySubprocessorChangesController::class, 'create'])->name('create');
    Route::post('/', [PrivacySubprocessorChangesController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacySubprocessorChangesController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacySubprocessorChangesController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacySubprocessorChangesController::class, 'destroy'])->name('destroy');
});
