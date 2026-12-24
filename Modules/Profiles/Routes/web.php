<?php
use Illuminate\Support\Facades\Route;
use Modules\Profiles\Http\Controllers\ProfileController;
Route::middleware(['web'])->group(function () {
    Route::get('/members/{username}', [ProfileController::class, 'show'])->name('profiles.show');
    Route::middleware(['auth'])->group(function () {
        Route::get('/my-profile', [ProfileController::class, 'edit'])->name('profiles.edit');
        Route::put('/my-profile', [ProfileController::class, 'update'])->name('profiles.update');
    });
});
