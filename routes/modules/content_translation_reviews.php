<?php

use App\Http\Controllers\ContentTranslationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('content-translation-reviews', ContentTranslationReviewController::class)
        ->parameters(['content-translation-reviews' => 'record'])
        ->names([
            'index' => 'content_translation_reviews.index',
            'create' => 'content_translation_reviews.create',
            'store' => 'content_translation_reviews.store',
            'edit' => 'content_translation_reviews.edit',
            'update' => 'content_translation_reviews.update',
            'destroy' => 'content_translation_reviews.destroy',
        ])->except(['show']);
});
