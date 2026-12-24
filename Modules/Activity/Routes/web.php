<?php

use Illuminate\Support\Facades\Route;
use Modules\Activity\Http\Controllers\ActivityController;

Route::middleware(['web', 'auth'])->get('/my-activity', [ActivityController::class, 'index'])->name('activity.index');
