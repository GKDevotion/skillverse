<?php
use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionMilestoneSignoffs\Http\Controllers\RetentionMilestoneSignoffsController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-milestone-signoffs')->name('my-focus-zone-retention-milestone-signoffs.')->group(function(){
 Route::get('/',[RetentionMilestoneSignoffsController::class,'index'])->name('index');
 Route::post('/',[RetentionMilestoneSignoffsController::class,'store'])->name('store');
 Route::delete('/{id}',[RetentionMilestoneSignoffsController::class,'destroy'])->whereNumber('id')->name('destroy');
});
