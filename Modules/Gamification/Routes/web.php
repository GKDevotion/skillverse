<?php

use Illuminate\Support\Facades\Route;
use Modules\Gamification\Http\Controllers\RewardsController;

Route::get('/leaderboard', [RewardsController::class, 'leaderboard'])->name('gamification.leaderboard');
Route::middleware('auth')->get('/my-rewards', [RewardsController::class, 'mine'])->name('gamification.mine');
