<?php

use App\Http\Controllers\AuthController;

Route::prefix('auth')->middleware('guest')->group(function(){
    Route::get('daftar', [AuthController::class, 'formUserDaftar'])->name('register.form');
    Route::post('daftar', [AuthController::class, 'storeNewUser'])->name('register.store');
    Route::get('masuk', [AuthController::class, 'formUserLogni'])->name('login');
    Route::post('masuk', [AuthController::class, 'formLoginProses'])->name('login.proses');

    // Forgot password ------------------------
    Route::get('forgot', [AuthController::class, 'userForgotPassword'])->name('forgot.password');
    Route::post('forgot', [AuthController::class, 'sendLinkResetPassword'])->name('forgot.password.send');
    Route::get('reset-password/{token}/{phone}', [AuthController::class, 'resetLink'])->name('password.reset');
    Route::post('password-update', [AuthController::class, 'updatePassword'])->name('password.update');
});

Route::middleware(['auth', 'check.status'])->group(function(){
    Route::get('verified-account', [AuthController::class, 'formVerifiedAccount'])->name('verified.page');
});

Route::post('/update-otp', [
    AuthController::class, 
    'getResendCode'
])->middleware('auth')->name('verified.resend');

Route::post('/verified-progres', [
    AuthController::class,
    'formProgresVerifiedAccount'
])->middleware('auth')->name('verified.proses');