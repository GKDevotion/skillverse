<?php
use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionMilestoneClosureReport\Http\Controllers\ClosureReportController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-milestone-closure-report')->name('my-focus-zone-retention-milestone-closure-report.')->group(function(){
 Route::get('/',[ClosureReportController::class,'index'])->name('index');
 Route::get('/export',[ClosureReportController::class,'export'])->name('export');
});
