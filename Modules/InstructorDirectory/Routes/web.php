<?php

use Illuminate\Support\Facades\Route;
use Modules\InstructorDirectory\Http\Controllers\InstructorDirectoryController;

Route::get('/instructors', [InstructorDirectoryController::class, 'index'])->name('instructors.directory');
Route::get('/instructors/{profile}', [InstructorDirectoryController::class, 'show'])->whereNumber('profile')->name('instructors.public-profile');

Route::middleware(['web', 'auth'])->prefix('my-instructor-profile')->name('instructor-directory.')->group(function () {
    Route::get('/', [InstructorDirectoryController::class, 'edit'])->name('edit');
    Route::put('/', [InstructorDirectoryController::class, 'update'])->name('update');
});
