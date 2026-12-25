<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementFollowUps\Http\Controllers\StatementFollowUpController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-statement-follow-ups')->name('focus-zone-statement-follow-ups.')->group(function(){
 Route::get('/',[StatementFollowUpController::class,'index'])->name('index');
 Route::post('/',[StatementFollowUpController::class,'store'])->name('store');
 Route::patch('/{followUp}',[StatementFollowUpController::class,'update'])->name('update');
 Route::delete('/{followUp}',[StatementFollowUpController::class,'destroy'])->name('destroy');
});
