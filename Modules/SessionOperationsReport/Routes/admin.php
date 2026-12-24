<?php
use Illuminate\Support\Facades\Route;
use Modules\SessionOperationsReport\Http\Controllers\SessionOperationsReportController;
Route::middleware(['web','auth'])->get('/admin/session-operations-report', [SessionOperationsReportController::class,'index'])
    ->name('admin.session-operations-report');
