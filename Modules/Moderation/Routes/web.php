<?php
use Illuminate\Support\Facades\Route;
use Modules\Moderation\Http\Controllers\ReportController;
use Modules\Moderation\Http\Controllers\ModerationAdminController;
Route::middleware(['web','auth'])->group(function () {
    Route::post('/content-reports',[ReportController::class,'store'])->middleware('throttle:5,10')->name('moderation.reports.store');
    // Add the same admin permission middleware used by your existing admin modules.
    Route::prefix('admin/moderation')->name('admin.moderation.')->group(function () {
        Route::get('/',[ModerationAdminController::class,'index'])->name('index');
        Route::patch('/{report}',[ModerationAdminController::class,'update'])->name('update');
    });
});
