<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeSla\Http\Controllers\StatementDisputeSlaController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-statement-disputes/{case}/sla')->name('focus-zone-statement-disputes.sla.')->group(function(){
 Route::get('/',[StatementDisputeSlaController::class,'edit'])->name('edit');
 Route::put('/',[StatementDisputeSlaController::class,'update'])->name('update');
});
