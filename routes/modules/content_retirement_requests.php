<?php

use App\Http\Controllers\ContentRetirementRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('content-retirement-requests', ContentRetirementRequestController::class)
        ->parameters(['content-retirement-requests' => 'record'])
        ->names([
            'index' => 'content_retirement_requests.index',
            'create' => 'content_retirement_requests.create',
            'store' => 'content_retirement_requests.store',
            'edit' => 'content_retirement_requests.edit',
            'update' => 'content_retirement_requests.update',
            'destroy' => 'content_retirement_requests.destroy',
        ])->except(['show']);
});
