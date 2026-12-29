<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseTopicCompetencyDemonstrationReviewsController;

Route::middleware(['web', 'auth'])->prefix('course-topic-competency-demonstration-reviews')->name('sv.p700.')->group(function () {
    Route::get('/', [CourseTopicCompetencyDemonstrationReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseTopicCompetencyDemonstrationReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseTopicCompetencyDemonstrationReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseTopicCompetencyDemonstrationReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseTopicCompetencyDemonstrationReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseTopicCompetencyDemonstrationReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseTopicCompetencyDemonstrationReviewsController::class, 'destroy'])->name('destroy');
});
