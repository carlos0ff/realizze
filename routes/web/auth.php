<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordRecoveryController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

/**
 *
 */
Route::prefix('auth')->name('auth.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::controller(AuthController::class)->group(function () {
            Route::get('entrar', 'create')->name('login');
            Route::post('entrar', 'store')->middleware('throttle:15,1')->name('login.store');
        });

        Route::controller(RegisterController::class)->group(function () {
            Route::get('cadastrar', 'create')->name('register');
            Route::post('cadastrar', 'store')->middleware('throttle:5,1')->name('register.store');
        });

        Route::prefix('recuperar')->name('password.')->controller(PasswordRecoveryController::class)->group(function () {
            Route::get('/', 'create')->name('request');
            Route::post('/confirmar', 'prepare')->name('prepare');

            Route::get('/confirmar', 'confirm')->name('confirm');
            Route::post('/', 'send')->middleware('throttle:5,1')->name('email');

            Route::get('/verificar', 'challenge')->name('challenge');
            Route::post('/verificar', 'verify')->middleware('throttle:10,1')->name('verify');
            Route::get('/{code}', 'edit')->whereUuid('code')->name('reset');
            Route::post('/resetar', 'update')->middleware('throttle:5,1')->name('update');
        });
    });

    Route::post('sair', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
});
