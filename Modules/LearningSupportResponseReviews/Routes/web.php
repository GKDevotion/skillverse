<?php
use App\Http\Controllers\LearningSupportResponseReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-support-response-reviews')->name('sv.p554.')->group(function() {
 Route::get('/',[LearningSupportResponseReviewsController::class,'index'])->name('index');
 Route::get('/create',[LearningSupportResponseReviewsController::class,'create'])->name('create');
 Route::post('/',[LearningSupportResponseReviewsController::class,'store'])->name('store');
 Route::get('/{record}',[LearningSupportResponseReviewsController::class,'show'])->name('show');
 Route::get('/{record}/edit',[LearningSupportResponseReviewsController::class,'edit'])->name('edit');
 Route::put('/{record}',[LearningSupportResponseReviewsController::class,'update'])->name('update');
 Route::delete('/{record}',[LearningSupportResponseReviewsController::class,'destroy'])->name('destroy');
});
