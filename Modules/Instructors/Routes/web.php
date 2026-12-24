<?php

use Illuminate\Support\Facades\Route;
use Modules\Instructors\Http\Controllers\InstructorController;
use Modules\Instructors\Http\Controllers\InstructorAdminController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/instructor-portal', [InstructorController::class, 'dashboard'])->name('instructors.dashboard');
    Route::post('/instructor-portal/apply', [InstructorController::class, 'apply'])->middleware('throttle:5,10')->name('instructors.apply');

    // Attach your existing Super Admin/Admin permission middleware before production.
    Route::prefix('admin/instructors')->name('admin.instructors.')->group(function () {
        Route::get('/', [InstructorAdminController::class, 'index'])->name('index');
        Route::patch('/{profile}/review', [InstructorAdminController::class, 'review'])->name('review');
    });
});
