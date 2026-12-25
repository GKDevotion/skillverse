<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeUpdates\Http\Controllers\StatementDisputeUpdateController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-statement-disputes/{case}/updates')->name('focus-zone-statement-disputes.updates.')->group(function(){
 Route::get('/',[StatementDisputeUpdateController::class,'index'])->name('index');
 Route::post('/',[StatementDisputeUpdateController::class,'store'])->name('store');
});
