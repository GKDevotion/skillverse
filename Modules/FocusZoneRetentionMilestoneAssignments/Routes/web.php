<?php
use Illuminate\Support\Facades\Route;
use App\Modules\FocusZoneRetentionMilestoneAssignments\Http\Controllers\FocusZoneRetentionMilestoneAssignmentsController;
Route::middleware(['web','auth'])->prefix('my-focus-zone-retention-milestone-assignments')->name('my-focus-zone-retention-milestone-assignments.')->group(function () {
    Route::get('/', [FocusZoneRetentionMilestoneAssignmentsController::class, 'index'])->name('index');
    Route::post('/', [FocusZoneRetentionMilestoneAssignmentsController::class, 'store'])->name('store');
    Route::delete('/{id}', [FocusZoneRetentionMilestoneAssignmentsController::class, 'destroy'])->whereNumber('id')->name('destroy');
});
