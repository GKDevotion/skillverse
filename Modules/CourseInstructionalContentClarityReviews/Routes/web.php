<?php
use App\Http\Controllers\CourseInstructionalContentClarityReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-instructional-content-clarity-reviews')
    ->name('course-instructional-content-clarity-reviews.')
    ->group(function () {
        Route::get('/', [CourseInstructionalContentClarityReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseInstructionalContentClarityReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseInstructionalContentClarityReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseInstructionalContentClarityReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseInstructionalContentClarityReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseInstructionalContentClarityReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseInstructionalContentClarityReviewsController::class, 'destroy'])->name('destroy');
    });
