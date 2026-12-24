<?php

use Illuminate\Support\Facades\Route;
use Modules\ResourceCollections\Http\Controllers\ResourceCollectionController;

Route::middleware(['web', 'auth'])->prefix('my-resource-collections')->name('resource-collections.')->group(function () {
    Route::get('/', [ResourceCollectionController::class, 'index'])->name('index');
    Route::post('/', [ResourceCollectionController::class, 'store'])->name('store');
    Route::post('/{collection}/items', [ResourceCollectionController::class, 'addItem'])->name('items.store');
    Route::delete('/{collection}', [ResourceCollectionController::class, 'destroy'])->name('destroy');
});
