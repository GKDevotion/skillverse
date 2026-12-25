<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusLabelInsights\Http\Controllers\FocusLabelInsightController;
Route::middleware(['web','auth'])->prefix('my-focus-label-insights')->name('focus-label-insights.')->group(function(){Route::get('/',[FocusLabelInsightController::class,'index'])->name('index');});