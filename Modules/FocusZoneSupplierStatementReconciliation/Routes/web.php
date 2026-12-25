<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneSupplierStatementReconciliation\Http\Controllers\SupplierStatementController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-supplier-statements')->name('focus-zone-supplier-statements.')->group(function(){
 Route::get('/',[SupplierStatementController::class,'index'])->name('index');
 Route::post('/',[SupplierStatementController::class,'store'])->name('store');
 Route::patch('/{line}/match',[SupplierStatementController::class,'updateMatch'])->name('match');
 Route::delete('/{line}',[SupplierStatementController::class,'destroy'])->name('destroy');
});
