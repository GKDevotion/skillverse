<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusZoneDisputeRetentionAssignments\Http\Controllers\RetentionAssignmentController;
Route::middleware(['auth'])->prefix('my-focus-zone-dispute-retention-assignments')->name('focus-zone.dispute-retention-assignments.')->group(function(){
 Route::get('/',[RetentionAssignmentController::class,'index'])->name('index');
 Route::post('/{archive}',[RetentionAssignmentController::class,'store'])->whereNumber('archive')->name('store');
 Route::put('/{assignment}',[RetentionAssignmentController::class,'update'])->name('update');
 Route::delete('/{assignment}',[RetentionAssignmentController::class,'destroy'])->name('destroy');
});
