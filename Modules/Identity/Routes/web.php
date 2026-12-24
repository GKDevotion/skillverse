<?php

use Illuminate\Support\Facades\Route;
use Modules\Identity\Http\Controllers\AuthController;
use Modules\Identity\Http\Controllers\OtpController;
use Modules\Identity\Http\Controllers\SocialAuthController;
use Modules\Identity\Http\Controllers\InstructorApplicationController;
use Modules\Identity\Http\Controllers\StudentDashboardController;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/login/otp', [OtpController::class, 'show'])->name('otp.login');
    Route::post('/login/otp/send', [OtpController::class, 'send'])->middleware('throttle:3,1')->name('otp.send');
    Route::post('/login/otp/verify', [OtpController::class, 'verify'])->middleware('throttle:5,1')->name('otp.verify');

    Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/apply', [InstructorApplicationController::class, 'create'])->name('apply');
    Route::post('/apply', [InstructorApplicationController::class, 'store'])->name('apply.store');
});
