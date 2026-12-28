<?php
use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionMilestoneClosureChecklist\Http\Controllers\RetentionMilestoneClosureChecklistController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-milestone-closure-checklists')->name('my-focus-zone-retention-milestone-closure-checklists.')->group(function(){
 Route::get('/',[RetentionMilestoneClosureChecklistController::class,'index'])->name('index');
 Route::post('/',[RetentionMilestoneClosureChecklistController::class,'store'])->name('store');
 Route::delete('/{id}',[RetentionMilestoneClosureChecklistController::class,'destroy'])->whereNumber('id')->name('destroy');
});
