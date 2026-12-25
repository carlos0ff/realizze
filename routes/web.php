<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Socialite;

use App\Http\Controllers\Blog\BlogController;
use App\Http\Controllers\Web\WebController;

use App\Http\Controllers\App\AppController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\SocialController;


/**
 * WEB ROUTES
 */
Route::prefix('web')->name('web.')->controller(WebController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/recursos', 'resources')->name('recursos');
    Route::get('/planos', 'plans')->name('planos');
    Route::get('/quem-somos', 'about')->name('quem-somos');
    Route::get('/termos', 'terms')->name('termos');
});

/**
 * BLOG ROUTES
 */
Route::prefix('blog')->name('blog.')->controller(BlogController::class)->group(function () {
    /** Listagem **/
    Route::get('/', 'index')->name('index');
    Route::get('/p/{page}', 'index')->name('page');

    /** Pesquisa **/
    Route::post('/buscar', 'search')->name('search');
    Route::get('/buscar/{search}/{page}', 'search')->name('search.page');

    /** Categorias **/
    Route::get('/em/{category}', 'category')->name('category');
    Route::get('/em/{category}/{page}', 'category')->name('category.page');

    // Artigos
    Route::get('/{uri}', 'show')->name('show');

});


/**
 * Autenticação
 */
Route::middleware('guest')->name('auth.')->group(function () {
    /** Entrar **/
    Route::get('/entrar', [AuthController::class, 'create'])->name('login');
    Route::post('/entrar', [AuthController::class, 'store'])->name('login.store');

    /** Cadastrar **/
    Route::get('/cadastrar', 'register')->name('register');
    Route::post('/cadastrar', 'registerStore')->name('register.store');

    /** Recuperar **/
    Route::get('/recuperar', 'forgot')->name('password.request');
    Route::post('/recuperar', 'forgotStore')->name('password.email');

    /** Recuperar **/
    Route::get('/recuperar/{code}', [AuthController::class, 'reset'])->name('password.reset');
    Route::post('/recuperar/resetar', [AuthController::class, 'resetStore'])->name('password.update');
});


/**
 * Aplicação
 */
Route::middleware('auth')->prefix('app') ->name('app.')->group(function () {

    // Dashboard
    Route::get('/', [AppController::class, 'index'])->name('home');

    // Receitas e despesas
    Route::prefix('receber')->name('receber.') ->group(function () {
        Route::get('/', [AppController::class, 'index'])->name('index');
        Route::get('/', [AppController::class, 'index'])->name('index');

    });
});
