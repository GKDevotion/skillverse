<?php
use App\Http\Controllers\CourseLearningMaterialReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('course-learning-material-reviews')->name('sv.p623.')->group(function () {
    Route::get('/', [CourseLearningMaterialReviewsController::class,'index'])->name('index');
    Route::get('/create', [CourseLearningMaterialReviewsController::class,'create'])->name('create');
    Route::post('/', [CourseLearningMaterialReviewsController::class,'store'])->name('store');
    Route::get('/{record}', [CourseLearningMaterialReviewsController::class,'show'])->name('show');
    Route::get('/{record}/edit', [CourseLearningMaterialReviewsController::class,'edit'])->name('edit');
    Route::put('/{record}', [CourseLearningMaterialReviewsController::class,'update'])->name('update');
    Route::delete('/{record}', [CourseLearningMaterialReviewsController::class,'destroy'])->name('destroy');
});
