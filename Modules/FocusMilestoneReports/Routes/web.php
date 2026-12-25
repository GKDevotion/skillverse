<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusMilestoneReports\Http\Controllers\FocusMilestoneReportController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-focus-milestone-report',[FocusMilestoneReportController::class,'index'])->name('focus-milestone-report.index');
});
