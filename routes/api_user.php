<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\UserAccountController;

Route::post('login', [UserAuthController::class, 'loginUser'])->name('user.auth.login');
Route::post('register', [UserAccountController::class, 'registerUser'])->name('user.auth.register');

Route::group(['prefix' => 'auth', 'middleware' => 'auth:api'], function () {
    Route::post('logout', [UserAuthController::class, 'logoutUser'])->name('user.auth.logout');
    Route::post('sessionToken', [UserAuthController::class, 'validateUser'])->name('user.validate');
});
