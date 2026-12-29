<?php

use App\Http\Controllers\CourseUpdateNotificationRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('course-update-notification-records', CourseUpdateNotificationRecordController::class)
        ->parameters(['course-update-notification-records' => 'record'])
        ->names([
            'index' => 'course_update_notification_records.index',
            'create' => 'course_update_notification_records.create',
            'store' => 'course_update_notification_records.store',
            'edit' => 'course_update_notification_records.edit',
            'update' => 'course_update_notification_records.update',
            'destroy' => 'course_update_notification_records.destroy',
        ])->except(['show']);
});
