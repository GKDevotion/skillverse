<?php

use Illuminate\Support\Facades\Route;
use Modules\ContentViews\Http\Controllers\ContentViewController;

Route::post('/content-views', [ContentViewController::class, 'store'])
    ->middleware('throttle:60,1')->name('content-views.store');
