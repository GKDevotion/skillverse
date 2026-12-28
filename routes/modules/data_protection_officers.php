<?php

use App\Http\Controllers\DataProtectionOfficersController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('data-protection-officers')->name('data_protection_officers.')->group(function () {
    Route::get('/', [DataProtectionOfficersController::class, 'index'])->name('index');
    Route::get('/create', [DataProtectionOfficersController::class, 'create'])->name('create');
    Route::post('/', [DataProtectionOfficersController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [DataProtectionOfficersController::class, 'edit'])->name('edit');
    Route::put('/{record}', [DataProtectionOfficersController::class, 'update'])->name('update');
    Route::delete('/{record}', [DataProtectionOfficersController::class, 'destroy'])->name('destroy');
});
