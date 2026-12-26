<?php

use App\Http\Controllers\Blog\BlogController;
use Illuminate\Support\Facades\Route;

/**
 * BLOG ROUTES
 */
Route::prefix('blog')->name('blog.')->where(['page' => '[1-9][0-9]*'])->controller(BlogController::class)->group(function () {
    /** Listagem **/
    Route::get('/', 'home')->name('index');
    Route::get('/p/{page}', 'index')->name('page');

    /** Pesquisa **/
    Route::post('/buscar', 'search')->name('search');
    Route::get('/buscar/{search}/{page}', 'search')->name('search.page');

    /** Categorias **/
    Route::get('/em/{category}', 'category')->name('category');
    Route::get('/em/{category}/{page}', 'category')->name('category.page');

    /** Artigos **/
    Route::get('/{uri}', 'show')->name('show');
});
