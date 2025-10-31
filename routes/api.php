<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;


    Route::middleware('api')->prefix('admin')->group(function(){
        Route::post('login' , [AdminController::class , 'login']);
        Route::post("otp" , [AdminController::class , 'otp']);
        Route::post('resendOtp' , [AdminController::class , 'resendOtp']);
        Route::post('logout' , [AdminController::class , 'logout'])->middleware('auth:sanctum');

    });
?>