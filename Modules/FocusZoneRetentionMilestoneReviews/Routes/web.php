<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneReviews\Http\Controllers\FocusZoneRetentionMilestoneReviewsController as C;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-milestone-reviews')->name('focus-zone.retention-milestone-reviews.')->group(function(){
 Route::get('/',[C::class,'index'])->name('index'); Route::post('/',[C::class,'store'])->name('store'); Route::delete('/{review}',[C::class,'destroy'])->name('destroy');
});