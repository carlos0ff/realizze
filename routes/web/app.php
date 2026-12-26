<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\App\AppController;

/**
 *
 */
Route::middleware('auth')->prefix('app')->name('app.')->controller(AppController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/receber', 'home')->name('receber.index');
});
