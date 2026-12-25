<?php
use Illuminate\Support\Facades\Route;
use Modules\DistractionCategories\Http\Controllers\DistractionCategoryController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-distraction-categories',[DistractionCategoryController::class,'index'])->name('distraction-categories.index');
    Route::post('/my-distraction-categories',[DistractionCategoryController::class,'store'])->name('distraction-categories.store');
    Route::delete('/my-distraction-categories/{category}',[DistractionCategoryController::class,'destroy'])->name('distraction-categories.destroy');
});
