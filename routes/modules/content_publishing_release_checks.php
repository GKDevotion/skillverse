<?php

use App\Http\Controllers\ContentPublishingReleaseCheckController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('content-publishing-release-checks', ContentPublishingReleaseCheckController::class)
        ->parameters(['content-publishing-release-checks' => 'record'])
        ->names([
            'index' => 'content_publishing_release_checks.index',
            'create' => 'content_publishing_release_checks.create',
            'store' => 'content_publishing_release_checks.store',
            'show' => 'content_publishing_release_checks.show',
            'edit' => 'content_publishing_release_checks.edit',
            'update' => 'content_publishing_release_checks.update',
            'destroy' => 'content_publishing_release_checks.destroy',
        ])->except(['show']);
});
