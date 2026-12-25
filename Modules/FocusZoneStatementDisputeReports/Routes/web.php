<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeReports\Http\Controllers\StatementDisputeReportController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-statement-dispute-reports')->name('focus-zone-statement-dispute-reports.')->group(function(){
 Route::get('/',[StatementDisputeReportController::class,'index'])->name('index');
 Route::get('/export',[StatementDisputeReportController::class,'export'])->name('export');
});
