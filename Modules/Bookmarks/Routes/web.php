<?php

use Illuminate\Support\Facades\Route;
use Modules\Bookmarks\Http\Controllers\BookmarkController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-saved-items', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/my-saved-items', [BookmarkController::class, 'store'])->name('bookmarks.store');
    Route::delete('/my-saved-items/{savedItem}', [BookmarkController::class, 'destroy'])->name('bookmarks.destroy');
});
