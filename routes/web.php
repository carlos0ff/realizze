<?php

use App\Http\Controllers\Auth\AuthenticateController;
use App\Http\Controllers\Auth\SocialController;

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Socialite;

Route::inertia('/', 'Web/home')->name('home');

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

    /** Autenticação social (OAuth) **/
    Route::prefix('{provider}')->name('social.')->controller(SocialController::class) ->group(function () {
        Route::get('/redirect', 'redirect')->whereIn('provider', ['google', 'facebook', 'github'])->name('redirect');
        Route::get('/callback', 'callback')->whereIn('provider', ['google', 'facebook', 'github'])->name('callback');
    });

    /** Visitantes **/
    Route::middleware('guest')->group(function () {
        Route::get('/entrar', [AuthenticateController::class, 'index']) ->name('login');
        Route::post('/entrar', [AuthenticateController::class, 'store'])->name('login.store');

    });

    /** Usuários autenticados **/
    Route::post('/sair', [AuthenticateController::class, 'destroy'])->middleware('auth')->name('logout');

});



