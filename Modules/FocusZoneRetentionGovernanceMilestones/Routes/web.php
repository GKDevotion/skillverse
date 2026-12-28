<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceMilestoneController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-milestones')->name('focus-zone-retention-governance-milestones.')->group(function () {
 Route::get('/', [GovernanceMilestoneController::class,'index'])->name('index');
 Route::get('/create', [GovernanceMilestoneController::class,'create'])->name('create');
 Route::post('/', [GovernanceMilestoneController::class,'store'])->name('store');
 Route::get('/{record}/edit', [GovernanceMilestoneController::class,'edit'])->name('edit');
 Route::put('/{record}', [GovernanceMilestoneController::class,'update'])->name('update');
 Route::delete('/{record}', [GovernanceMilestoneController::class,'destroy'])->name('destroy');
});
