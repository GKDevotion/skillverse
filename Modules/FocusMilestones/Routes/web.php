<?php
use Illuminate\Support\Facades\Route;
use Modules\FocusMilestones\Http\Controllers\FocusMilestoneController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/my-focus-milestones',[FocusMilestoneController::class,'index'])->name('focus-milestones.index');
    Route::post('/my-focus-milestones',[FocusMilestoneController::class,'store'])->name('focus-milestones.store');
    Route::patch('/my-focus-milestones/{milestone}',[FocusMilestoneController::class,'update'])->name('focus-milestones.update');
    Route::delete('/my-focus-milestones/{milestone}',[FocusMilestoneController::class,'destroy'])->name('focus-milestones.destroy');
});
