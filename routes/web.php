<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->name('auth.')->group(function () {

    Route::controller(LoginController::class)->group(function () {

        Route::middleware('guest')->group(function () {

            Route::get('/entrar', 'index')
                ->name('login');

            Route::post('/entrar', 'store')
                ->name('login.store');

        });

        Route::post('/sair', 'destroy')
            ->middleware('auth')
            ->name('logout');

    });

});

Route::middleware('auth')->group(function () {

    Route::inertia('/app', 'App/app')
        ->name('app');

});
