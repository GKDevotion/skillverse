<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceCommunicationController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-communications')->name('focus-zone-retention-governance-communications.')->group(function () {
 Route::get('/', [GovernanceCommunicationController::class,'index'])->name('index');
 Route::get('/create', [GovernanceCommunicationController::class,'create'])->name('create');
 Route::post('/', [GovernanceCommunicationController::class,'store'])->name('store');
 Route::get('/{record}/edit', [GovernanceCommunicationController::class,'edit'])->name('edit');
 Route::put('/{record}', [GovernanceCommunicationController::class,'update'])->name('update');
 Route::delete('/{record}', [GovernanceCommunicationController::class,'destroy'])->name('destroy');
});
