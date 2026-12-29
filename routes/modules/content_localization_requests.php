<?php

use App\Http\Controllers\ContentLocalizationRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('content-localization-requests', ContentLocalizationRequestController::class)
        ->parameters(['content-localization-requests' => 'record'])
        ->names([
            'index' => 'content_localization_requests.index',
            'create' => 'content_localization_requests.create',
            'store' => 'content_localization_requests.store',
            'show' => 'content_localization_requests.show',
            'edit' => 'content_localization_requests.edit',
            'update' => 'content_localization_requests.update',
            'destroy' => 'content_localization_requests.destroy',
        ])->except(['show']);
});
