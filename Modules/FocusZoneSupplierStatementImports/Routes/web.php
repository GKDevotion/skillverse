<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneSupplierStatementImports\Http\Controllers\SupplierStatementImportController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-supplier-statements/import')->name('focus-zone-supplier-statements.import.')->group(function(){
 Route::get('/',[SupplierStatementImportController::class,'index'])->name('index');
 Route::post('/',[SupplierStatementImportController::class,'store'])->name('store');
});
