<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceComplianceCheckController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-compliance-checks')->name('focus-zone-retention-governance-compliance-checks.')->group(function () {
 Route::get('/', [GovernanceComplianceCheckController::class,'index'])->name('index');
 Route::get('/create', [GovernanceComplianceCheckController::class,'create'])->name('create');
 Route::post('/', [GovernanceComplianceCheckController::class,'store'])->name('store');
 Route::get('/{record}/edit', [GovernanceComplianceCheckController::class,'edit'])->name('edit');
 Route::put('/{record}', [GovernanceComplianceCheckController::class,'update'])->name('update');
 Route::delete('/{record}', [GovernanceComplianceCheckController::class,'destroy'])->name('destroy');
});
