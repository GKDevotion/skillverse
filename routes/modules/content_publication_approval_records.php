<?php

use App\Http\Controllers\ContentPublicationApprovalRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('content-publication-approval-records', ContentPublicationApprovalRecordController::class)
        ->parameters(['content-publication-approval-records' => 'record'])
        ->names([
            'index' => 'content_publication_approval_records.index',
            'create' => 'content_publication_approval_records.create',
            'store' => 'content_publication_approval_records.store',
            'edit' => 'content_publication_approval_records.edit',
            'update' => 'content_publication_approval_records.update',
            'destroy' => 'content_publication_approval_records.destroy',
        ])->except(['show']);
});
