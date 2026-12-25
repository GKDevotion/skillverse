<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementPeriodReports\Http\Controllers\StatementPeriodReportController;
Route::middleware(['web','auth'])->get('/my-focus-zone-statement-period-report',[StatementPeriodReportController::class,'index'])->name('focus-zone-statement-period-report.index');
