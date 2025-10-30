<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authentication\RegisterController;
use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\Authentication\ResetPasswordController;

Route::prefix('auth')->group(function () {
    Route::post('register/request-otp', [RegisterController::class, 'requestOtp']);
    Route::post('register/verify-otp', [RegisterController::class, 'verifyOtp']);

    Route::post('login/request-otp', [LoginController::class, 'requestOtp']);
    Route::post('login/verify-otp', [LoginController::class, 'verifyOtp']);

    Route::post('reset-password/request-otp', [ResetPasswordController::class, 'requestResetOtp']);
    Route::post('reset-password/verify-otp', [ResetPasswordController::class, 'verifyResetOtp']);
});