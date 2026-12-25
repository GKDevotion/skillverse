<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputes\Http\Controllers\StatementDisputeController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-statement-disputes')->name('focus-zone-statement-disputes.')->group(function(){
 Route::get('/',[StatementDisputeController::class,'index'])->name('index');
 Route::get('/create',[StatementDisputeController::class,'create'])->name('create');
 Route::post('/',[StatementDisputeController::class,'store'])->name('store');
 Route::get('/{case}',[StatementDisputeController::class,'show'])->name('show');
 Route::put('/{case}',[StatementDisputeController::class,'update'])->name('update');
});
