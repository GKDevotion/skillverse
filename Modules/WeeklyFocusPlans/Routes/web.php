<?php
use Illuminate\Support\Facades\Route;
use Modules\WeeklyFocusPlans\Http\Controllers\WeeklyFocusPlanController;
Route::middleware(['web','auth'])->prefix('my-weekly-focus-plan')->name('weekly-focus-plans.')->group(function(){Route::get('/',[WeeklyFocusPlanController::class,'index'])->name('index');Route::put('/',[WeeklyFocusPlanController::class,'update'])->name('update');});