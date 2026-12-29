<?php

use App\Http\Controllers\ContentPublicationReadinessCheckController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('content-publication-readiness-checks', ContentPublicationReadinessCheckController::class)
        ->parameters(['content-publication-readiness-checks' => 'record'])
        ->names([
            'index' => 'content_publication_readiness_checks.index',
            'create' => 'content_publication_readiness_checks.create',
            'store' => 'content_publication_readiness_checks.store',
            'edit' => 'content_publication_readiness_checks.edit',
            'update' => 'content_publication_readiness_checks.update',
            'destroy' => 'content_publication_readiness_checks.destroy',
        ])->except(['show']);
});
