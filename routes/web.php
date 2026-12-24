<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index'])
    ->name('public.home');

require base_path('Modules/Identity/Routes/web.php');
require base_path('Modules/Catalog/Routes/web.php');