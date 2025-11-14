<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthAdminController;
use App\Http\Controllers\Auth\AdminAccountController;

Route::post('login', [AuthAdminController::class, 'loginAdmin'])->name('auth.admin.login');

Route::group(['prefix' => 'auth', 'middleware' => 'auth:admin'], function () {
    Route::post('logout', [AuthAdminController::class, 'logoutAdmin'])->name('auth.admin.logout');
    Route::post('sessionToken', [AuthAdminController::class, 'validateAdmin'])->name('admin.validate');
    Route::post('register', [AdminAccountController::class, 'registerAdmin'])->name('auth.admin.register');
});
