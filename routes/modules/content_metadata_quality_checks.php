<?php

use App\Http\Controllers\ContentMetadataQualityCheckController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('content-metadata-quality-checks', ContentMetadataQualityCheckController::class)
        ->parameters(['content-metadata-quality-checks' => 'record'])
        ->names([
            'index' => 'content_metadata_quality_checks.index',
            'create' => 'content_metadata_quality_checks.create',
            'store' => 'content_metadata_quality_checks.store',
            'show' => 'content_metadata_quality_checks.show',
            'edit' => 'content_metadata_quality_checks.edit',
            'update' => 'content_metadata_quality_checks.update',
            'destroy' => 'content_metadata_quality_checks.destroy',
        ])->except(['show']);
});
