<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusArchive\Http\Controllers\FocusArchiveController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-focus-archive',[FocusArchiveController::class,'index'])->name('focus-archive.index');
});
