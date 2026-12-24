<?php
use Illuminate\Support\Facades\Route;
use Modules\InstructorSessionExport\Http\Controllers\InstructorSessionExportController;
Route::middleware(['web','auth'])->get('/instructor/session-bookings/export', [InstructorSessionExportController::class,'download'])
    ->name('instructor.session-bookings.export');
