<?php

use App\Http\Controllers\CourseInstructionalDeliveryConsistencyAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-instructional-delivery-consistency-assessments')
    ->name('course-instructional-delivery-consistency-assessments.')
    ->group(function () {
        Route::get('/', [CourseInstructionalDeliveryConsistencyAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [CourseInstructionalDeliveryConsistencyAssessmentController::class, 'create'])->name('create');
        Route::post('/', [CourseInstructionalDeliveryConsistencyAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseInstructionalDeliveryConsistencyAssessmentController::class, 'show'])->name('show');
    });
