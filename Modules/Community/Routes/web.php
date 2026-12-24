<?php

use Illuminate\Support\Facades\Route;
use Modules\Community\Http\Controllers\CommunityController;

Route::middleware(['web'])->group(function () {
    Route::get('/community', [CommunityController::class, 'index'])->name('community.index');
    Route::get('/community/{topic:slug}', [CommunityController::class, 'show'])->name('community.show');
    Route::middleware(['auth'])->group(function () {
        Route::post('/community', [CommunityController::class, 'storeTopic'])
            ->middleware('throttle:5,1')->name('community.store');
        Route::post('/community/{topic:slug}/replies', [CommunityController::class, 'storeReply'])
            ->middleware('throttle:10,1')->name('community.replies.store');
        Route::post('/community/report', [CommunityController::class, 'report'])
            ->middleware('throttle:5,1')->name('community.report');
    });
});
