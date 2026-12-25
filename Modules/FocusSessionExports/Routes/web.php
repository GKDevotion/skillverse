<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusSessionExports\Http\Controllers\FocusSessionExportController;
Route::middleware(['web','auth'])->get('/my-focus-sessions/export',FocusSessionExportController::class)->middleware('throttle:10,1')->name('focus-sessions.export');