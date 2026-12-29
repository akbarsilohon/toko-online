<?php

use App\Http\Controllers\AuthController;

Route::prefix('auth')->middleware('guest')->group(function(){
    Route::get('daftar', [AuthController::class, 'formUserDaftar'])->name('register.form');
    Route::post('daftar', [AuthController::class, 'storeNewUser'])->name('register.store');
});