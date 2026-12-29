<?php

use App\Http\Controllers\AuthController;

Route::prefix('auth')->middleware('guest')->group(function(){
    Route::get('daftar', [AuthController::class, 'formUserDaftar'])->name('register.form');
    Route::post('daftar', [AuthController::class, 'storeNewUser'])->name('register.store');
    Route::get('masuk', [AuthController::class, 'formUserLogni'])->name('login');
    Route::post('masuk', [AuthController::class, 'formLoginProses'])->name('login.proses');
});