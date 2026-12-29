<?php

use App\Http\Controllers\ContentVersionHistoryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('content-version-histories', ContentVersionHistoryController::class)
        ->parameters(['content-version-histories' => 'record'])
        ->names([
            'index' => 'content_version_histories.index',
            'create' => 'content_version_histories.create',
            'store' => 'content_version_histories.store',
            'edit' => 'content_version_histories.edit',
            'update' => 'content_version_histories.update',
            'destroy' => 'content_version_histories.destroy',
        ])->except(['show']);
});
