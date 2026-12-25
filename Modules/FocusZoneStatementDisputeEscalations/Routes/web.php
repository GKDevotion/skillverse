<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeEscalations\Http\Controllers\StatementDisputeEscalationController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-statement-disputes/{case}/escalations')->name('focus-zone-statement-disputes.escalations.')->group(function(){
 Route::get('/',[StatementDisputeEscalationController::class,'index'])->name('index');
 Route::post('/',[StatementDisputeEscalationController::class,'store'])->name('store');
});
