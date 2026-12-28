<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceAnnualPlanController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-annual-plans')->name('focus-zone-retention-governance-annual-plans.')->group(function () {
 Route::get('/', [GovernanceAnnualPlanController::class,'index'])->name('index');
 Route::get('/create', [GovernanceAnnualPlanController::class,'create'])->name('create');
 Route::post('/', [GovernanceAnnualPlanController::class,'store'])->name('store');
 Route::get('/{record}/edit', [GovernanceAnnualPlanController::class,'edit'])->name('edit');
 Route::put('/{record}', [GovernanceAnnualPlanController::class,'update'])->name('update');
 Route::delete('/{record}', [GovernanceAnnualPlanController::class,'destroy'])->name('destroy');
});
