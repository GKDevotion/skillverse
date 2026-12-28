<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GovernanceTrainingRecordController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-governance-training-records')->name('focus-zone-retention-governance-training-records.')->group(function () {
 Route::get('/', [GovernanceTrainingRecordController::class,'index'])->name('index');
 Route::get('/create', [GovernanceTrainingRecordController::class,'create'])->name('create');
 Route::post('/', [GovernanceTrainingRecordController::class,'store'])->name('store');
 Route::get('/{record}/edit', [GovernanceTrainingRecordController::class,'edit'])->name('edit');
 Route::put('/{record}', [GovernanceTrainingRecordController::class,'update'])->name('update');
 Route::delete('/{record}', [GovernanceTrainingRecordController::class,'destroy'])->name('destroy');
});
