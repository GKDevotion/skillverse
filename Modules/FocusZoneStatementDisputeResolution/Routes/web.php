<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeResolution\Http\Controllers\StatementDisputeResolutionController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-statement-disputes/{case}/resolution')->name('focus-zone-statement-disputes.resolution.')->group(function(){
 Route::get('/',[StatementDisputeResolutionController::class,'create'])->name('create');
 Route::post('/',[StatementDisputeResolutionController::class,'store'])->name('store');
});
