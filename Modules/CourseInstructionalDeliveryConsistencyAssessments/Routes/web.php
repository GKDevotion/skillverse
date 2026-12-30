<?php

use App\Http\Controllers\CourseInstructionalDeliveryConsistencyAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-instructional-delivery-consistency-assessments')->name('course-instructional-delivery-consistency-assessments.')->group(function () {
    Route::get('/', [CourseInstructionalDeliveryConsistencyAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [CourseInstructionalDeliveryConsistencyAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [CourseInstructionalDeliveryConsistencyAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseInstructionalDeliveryConsistencyAssessmentsController::class, 'show'])->name('show');
});
