<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceMeetingMinuteController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-meeting-minutes')->name('focus-zone-retention-governance-meeting-minutes.')->group(function () {
 Route::get('/', [GovernanceMeetingMinuteController::class,'index'])->name('index');
 Route::get('/create', [GovernanceMeetingMinuteController::class,'create'])->name('create');
 Route::post('/', [GovernanceMeetingMinuteController::class,'store'])->name('store');
 Route::get('/{record}/edit', [GovernanceMeetingMinuteController::class,'edit'])->name('edit');
 Route::put('/{record}', [GovernanceMeetingMinuteController::class,'update'])->name('update');
 Route::delete('/{record}', [GovernanceMeetingMinuteController::class,'destroy'])->name('destroy');
});
