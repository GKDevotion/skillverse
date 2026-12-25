<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneStatementDisputeEvidence\Http\Controllers\StatementDisputeEvidenceController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-statement-disputes/{case}/evidence')->name('focus-zone-statement-disputes.evidence.')->group(function(){
 Route::get('/',[StatementDisputeEvidenceController::class,'index'])->name('index');
 Route::post('/',[StatementDisputeEvidenceController::class,'store'])->name('store');
 Route::get('/{evidence}/download',[StatementDisputeEvidenceController::class,'download'])->name('download');
 Route::delete('/{evidence}',[StatementDisputeEvidenceController::class,'destroy'])->name('destroy');
});
