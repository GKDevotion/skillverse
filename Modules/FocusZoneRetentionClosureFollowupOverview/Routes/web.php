<?php

use App\Http\Controllers\RetentionClosureFollowupOverviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->get(
    '/my-focus-zone-retention-closure-followup-overview',
    [RetentionClosureFollowupOverviewController::class, 'index']
)->name('focus-zone-retention-closure-followup-overview.index');
