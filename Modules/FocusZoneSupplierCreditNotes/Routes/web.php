<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneSupplierCreditNotes\Http\Controllers\SupplierCreditNoteController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-supplier-credit-notes')->name('focus-zone-supplier-credit-notes.')->group(function () {
    Route::get('/',[SupplierCreditNoteController::class,'index'])->name('index');
    Route::get('/create',[SupplierCreditNoteController::class,'create'])->name('create');
    Route::post('/',[SupplierCreditNoteController::class,'store'])->name('store');
    Route::get('/{creditNote}',[SupplierCreditNoteController::class,'show'])->name('show');
    Route::patch('/{creditNote}',[SupplierCreditNoteController::class,'update'])->name('update');
});
