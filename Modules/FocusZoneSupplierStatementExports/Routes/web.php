<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneSupplierStatementExports\Http\Controllers\SupplierStatementExportController;
Route::middleware(['web','auth'])->get('/my-focus-zone-supplier-statements/export',SupplierStatementExportController::class)->name('focus-zone-supplier-statements.export');
