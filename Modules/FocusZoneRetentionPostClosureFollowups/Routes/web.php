<?php

use App\Http\Controllers\RetentionPostClosureFollowupController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-post-closure-followups')
    ->name('focus-zone-retention-post-closure-followups.')
    ->group(function () {
        Route::get('/', [RetentionPostClosureFollowupController::class, 'index'])->name('index');
        Route::post('/', [RetentionPostClosureFollowupController::class, 'store'])->name('store');
        Route::put('/{followup}', [RetentionPostClosureFollowupController::class, 'update'])->name('update');
        Route::delete('/{followup}', [RetentionPostClosureFollowupController::class, 'destroy'])->name('destroy');
    });
