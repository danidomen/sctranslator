<?php

use App\Http\Controllers\APIController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [IndexController::class, 'index'])->name('homepage');

Route::post('/api/query-data', [APIController::class, 'queryData'])->middleware('ajax.only');
Route::post('/api/set-data', [APIController::class, 'setData'])->middleware('ajax.only');
Route::post('/api/create-account', [APIController::class, 'createAccount'])->middleware('ajax.only');
Route::post('/api/upload', [APIController::class, 'upload'])->middleware('ajax.only')->name('upload');

Route::get('/sitemap.xml', [IndexController::class, 'sitemap'])->name('sitemap');
Route::get('/public-catalogs', [IndexController::class, 'publicCatalogs']);
Route::get('/download', [IndexController::class, 'download'])->name('download');
Route::get('/edit/{locale}/{hash}/{token_admin?}', [IndexController::class, 'edit']);


