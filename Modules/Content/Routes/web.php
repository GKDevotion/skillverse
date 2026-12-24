<?php

use Illuminate\Support\Facades\Route;
use Modules\Content\Http\Controllers\AdminContentController;
use Modules\Content\Http\Controllers\PublicContentController;

Route::get('/articles', [PublicContentController::class, 'index'])->name('content.public.index');
Route::get('/articles/{slug}', [PublicContentController::class, 'show'])->name('content.public.show');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:Admin|Super Admin|Instructor'])->group(function () {
    Route::resource('content', AdminContentController::class)->except(['show']);
});
