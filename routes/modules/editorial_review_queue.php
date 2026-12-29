<?php

use App\Http\Controllers\EditorialReviewQueueController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('editorial-review-queue', EditorialReviewQueueController::class)
        ->parameters(['editorial-review-queue' => 'record'])
        ->names([
            'index' => 'editorial_review_queue.index',
            'create' => 'editorial_review_queue.create',
            'store' => 'editorial_review_queue.store',
            'show' => 'editorial_review_queue.show',
            'edit' => 'editorial_review_queue.edit',
            'update' => 'editorial_review_queue.update',
            'destroy' => 'editorial_review_queue.destroy',
        ])->except(['show']);
});
