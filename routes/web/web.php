<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Web\WebController;

/**
 * WEB ROUTES
 */
Route::name('web.')->controller(WebController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/recursos', 'resources')->name('recursos');
    Route::get('/planos', 'plans')->name('planos');
    Route::get('/quem-somos', 'about')->name('quem-somos');
    Route::get('/termos', 'terms')->name('termos');
    Route::get('/privacidade', 'privacy')->name('privacidade');
});

