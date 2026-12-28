<?php
use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionMilestoneClosureBlockers\Http\Controllers\ClosureBlockerController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-milestone-closure-blockers')->name('my-focus-zone-retention-milestone-closure-blockers.')->group(function(){
 Route::get('/',[ClosureBlockerController::class,'index'])->name('index');
 Route::post('/',[ClosureBlockerController::class,'store'])->name('store');
 Route::delete('/{id}',[ClosureBlockerController::class,'destroy'])->whereNumber('id')->name('destroy');
});
