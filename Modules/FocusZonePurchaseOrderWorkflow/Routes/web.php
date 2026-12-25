<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZonePurchaseOrderWorkflow\Http\Controllers\FocusZonePurchaseOrderWorkflowController as C;
Route::middleware(['web','auth'])->patch('/my-focus-zone-purchase-orders/{order}/status',[C::class,'update'])->name('focus-zone-purchase-orders.status');
