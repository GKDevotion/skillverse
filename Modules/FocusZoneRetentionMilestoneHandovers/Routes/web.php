<?php
use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionMilestoneHandovers\Http\Controllers\MilestoneHandoverController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-milestone-handovers')->name('my-focus-zone-retention-milestone-handovers.')->group(function(){
 Route::get('/',[MilestoneHandoverController::class,'index'])->name('index');
 Route::post('/',[MilestoneHandoverController::class,'store'])->name('store');
 Route::delete('/{id}',[MilestoneHandoverController::class,'destroy'])->whereNumber('id')->name('destroy');
});
