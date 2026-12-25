<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeWorkflow\Http\Controllers\StatementDisputeWorkflowController;
Route::middleware(['web','auth'])->put('/my-focus-zone-statement-disputes/{case}/workflow',[StatementDisputeWorkflowController::class,'update'])->name('focus-zone-statement-disputes.workflow.update');
