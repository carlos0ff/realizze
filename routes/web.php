<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SocialAuthController;

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Socialite;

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
         * Autenticação social (OAuth)
         */
        Route::prefix('{provider}')
            ->name('social.')
            ->controller(SocialAuthController::class)
            ->group(function () {

                Route::get('/redirect', 'redirect')
                    ->whereIn('provider', ['google', 'facebook', 'github'])
                    ->name('redirect');

                Route::get('/callback', 'callback')
                    ->whereIn('provider', ['google', 'facebook', 'github'])
                    ->name('callback');

            });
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



