<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementMatching\Http\Controllers\StatementMatchingController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-statement-matching')->name('focus-zone-statement-matching.')->group(function(){
 Route::get('/',[StatementMatchingController::class,'index'])->name('index');
 Route::post('/{line}/match',[StatementMatchingController::class,'match'])->name('match');
 Route::delete('/{line}/match',[StatementMatchingController::class,'unmatch'])->name('unmatch');
});
