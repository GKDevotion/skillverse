<?php
use Illuminate\Support\Facades\Route; use Modules\DailyFocusTargets\Http\Controllers\DailyFocusTargetController;
Route::middleware(['web','auth'])->prefix('my-daily-focus-target')->name('daily-focus-targets.')->group(function(){Route::get('/',[DailyFocusTargetController::class,'index'])->name('index');Route::put('/',[DailyFocusTargetController::class,'update'])->name('update');});