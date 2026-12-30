<?php

use App\Http\Controllers\dashboard\IndexController;

Route::prefix('dashboard')->middleware(['auth', 'check.status'])->group(function(){
    Route::get('/', [IndexController::class, 'indexDashboard'])->name('dashboard');
    Route::post('logout', [IndexController::class, 'userLogout'])->name('user.logout');
});