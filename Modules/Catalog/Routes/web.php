<?php
use Illuminate\Support\Facades\Route;
use Modules\Catalog\Http\Controllers\PublicCategoryController;
use Modules\Catalog\Http\Controllers\InterestController;
use Modules\Catalog\Http\Controllers\Admin\CategoryController as AdminCategoryController;
Route::get('/explore',[PublicCategoryController::class,'index'])->name('public.explore');
Route::get('/categories/{slug}',[PublicCategoryController::class,'show'])->name('public.categories.show');
Route::middleware('auth')->prefix('student')->name('student.')->group(function(){
 Route::get('/interests',[InterestController::class,'edit'])->name('interests.edit');
 Route::put('/interests',[InterestController::class,'update'])->name('interests.update');
});
Route::middleware(['auth','role:Admin|Super Admin'])->prefix('admin')->name('admin.')->group(function(){
 Route::resource('categories',AdminCategoryController::class)->except(['show']);
});
