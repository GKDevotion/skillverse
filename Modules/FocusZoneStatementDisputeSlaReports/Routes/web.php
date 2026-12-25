<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeSlaReports\Http\Controllers\StatementDisputeSlaReportController;
Route::middleware(['web','auth'])->get('/my-focus-zone-statement-dispute-sla',[StatementDisputeSlaReportController::class,'index'])->name('focus-zone-statement-dispute-sla.index');
