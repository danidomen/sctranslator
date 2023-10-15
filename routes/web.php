<?php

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
Route::post('/query-data', [IndexController::class, 'queryData'])->middleware('ajax.only');
Route::post('/set-data', [IndexController::class, 'setData'])->middleware('ajax.only');
Route::post('/create-account', [IndexController::class, 'createAccount'])->middleware('ajax.only');
Route::get('/download', [IndexController::class, 'download'])->name('download');
Route::post('/upload', [IndexController::class, 'upload'])->middleware('ajax.only')->name('upload');
Route::get('/edit/{locale}/{hash}/{token_admin?}', [IndexController::class, 'edit']);


