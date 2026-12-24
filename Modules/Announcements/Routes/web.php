<?php

use Illuminate\Support\Facades\Route;
use Modules\Announcements\Http\Controllers\AnnouncementController;
use Modules\Announcements\Http\Controllers\AdminAnnouncementController;

Route::middleware('web')->group(function () {
    Route::get('/announcements', [AnnouncementController::class,'index'])->name('announcements.index');
    Route::post('/announcements/{announcement}/read', [AnnouncementController::class,'markRead'])
        ->middleware('auth')->name('announcements.read');
});
Route::middleware(['web','auth'])->prefix('admin/announcements')->name('admin.announcements.')->group(function () {
    Route::get('/', [AdminAnnouncementController::class,'index'])->name('index');
    Route::get('/create', [AdminAnnouncementController::class,'create'])->name('create');
    Route::post('/', [AdminAnnouncementController::class,'store'])->name('store');
    Route::get('/{announcement}/edit', [AdminAnnouncementController::class,'edit'])->name('edit');
    Route::put('/{announcement}', [AdminAnnouncementController::class,'update'])->name('update');
    Route::delete('/{announcement}', [AdminAnnouncementController::class,'destroy'])->name('destroy');
});
