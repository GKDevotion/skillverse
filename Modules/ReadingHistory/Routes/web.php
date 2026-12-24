<?php

use Illuminate\Support\Facades\Route;
use Modules\ReadingHistory\Http\Controllers\ReadingHistoryController;

Route::middleware('auth')->get('/my-reading-history', [ReadingHistoryController::class, 'index'])->name('reading-history.index');
