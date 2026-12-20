<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;


Route::inertia('/', 'Landing/home')->name('home');

/**
 * Aplicação
 */
Route::middleware('auth')->group(function () {
    Route::inertia('/app', 'App/app')->name('app');
});


/**
 * Autenticação
 */
Route::prefix('auth')->name('auth.')->group(function () {

    /**
     * Visitantes
     */
    Route::middleware('guest')->group(function () {

        Route::get('/entrar', [LoginController::class, 'index']) ->name('login');
        Route::post('/entrar', [LoginController::class, 'store'])->name('login.store');

    });

    /**
     * Usuários autenticados
     */
    Route::post('/sair', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

});

