<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementMatchHistory\Http\Controllers\StatementMatchHistoryController;
Route::middleware(['web','auth'])->get('/my-focus-zone-supplier-statements/{line}/history',[StatementMatchHistoryController::class,'index'])->name('focus-zone-statement-match-history.index');
