<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusPeriodComparison\Http\Controllers\FocusPeriodComparisonController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-focus-comparison',[FocusPeriodComparisonController::class,'index'])->name('focus-comparison.index');
});
