<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceStakeholderController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-stakeholders')->name('focus-zone-retention-governance-stakeholders.')->group(function () {
 Route::get('/', [GovernanceStakeholderController::class,'index'])->name('index');
 Route::get('/create', [GovernanceStakeholderController::class,'create'])->name('create');
 Route::post('/', [GovernanceStakeholderController::class,'store'])->name('store');
 Route::get('/{record}/edit', [GovernanceStakeholderController::class,'edit'])->name('edit');
 Route::put('/{record}', [GovernanceStakeholderController::class,'update'])->name('update');
 Route::delete('/{record}', [GovernanceStakeholderController::class,'destroy'])->name('destroy');
});
