<?php

use Illuminate\Support\Facades\Route;
use Modules\CoursePrerequisites\Http\Controllers\CoursePrerequisiteAdminController;

Route::middleware(['web','auth'])->prefix('admin/course-prerequisites')->name('admin.course-prerequisites.')->group(function () {
    Route::get('/',[CoursePrerequisiteAdminController::class,'index'])->name('index');
    Route::post('/',[CoursePrerequisiteAdminController::class,'store'])->name('store');
    Route::delete('/{prerequisite}',[CoursePrerequisiteAdminController::class,'destroy'])->name('destroy');
});
