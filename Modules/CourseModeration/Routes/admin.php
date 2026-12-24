<?php
use Illuminate\Support\Facades\Route;
use Modules\CourseModeration\Http\Controllers\CourseModerationController;
Route::middleware(['web','auth'])->prefix('admin/curriculum-review')->name('admin.curriculum-review.')->group(function(){Route::get('/',[CourseModerationController::class,'index'])->name('index');Route::patch('/{draftId}',[CourseModerationController::class,'review'])->name('review');Route::get('/{draftId}/history',[CourseModerationController::class,'history'])->name('history');});
