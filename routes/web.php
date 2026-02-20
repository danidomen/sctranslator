<?php

use App\Http\Controllers\APIController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::get('/', [IndexController::class, 'index'])->name('homepage');
Route::get('/sitemap.xml', [IndexController::class, 'sitemap'])->name('sitemap');
Route::get('/public-catalogs', [IndexController::class, 'publicCatalogs']);
Route::get('/download', [IndexController::class, 'download'])->name('download');

// Edit: if token provided and not logged in -> redirect to login with intent
// Edit: if hash is 'global' or no token -> public read-only
Route::get('/edit/{locale}/{hash}/{token_admin?}', [IndexController::class, 'edit'])->name('edit');

// Login required screen when accessing with token without auth
Route::get('/edit-login-required', [IndexController::class, 'editLoginRequired'])->name('edit.login_required')->middleware('guest');

/*
|--------------------------------------------------------------------------
| API routes
|--------------------------------------------------------------------------
*/

Route::post('/api/query-data', [APIController::class, 'queryData'])->middleware('ajax.only');
Route::post('/api/set-data', [APIController::class, 'setData'])->middleware('ajax.only');
Route::post('/api/create-account', [APIController::class, 'createAccount'])->middleware('ajax.only');
Route::post('/api/upload', [APIController::class, 'upload'])->middleware('ajax.only')->name('upload');

/*
|--------------------------------------------------------------------------
| Auth routes (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Dashboard (authenticated)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/migrate-legacy', [DashboardController::class, 'migrateLegacyForm'])->name('dashboard.migrate-legacy');
    Route::post('/dashboard/migrate-legacy', [DashboardController::class, 'migrateLegacy'])->name('dashboard.migrate-legacy.store');
    Route::get('/dashboard/create-account', [DashboardController::class, 'createAccountForm'])->name('dashboard.create-account');
    Route::post('/dashboard/create-account', [DashboardController::class, 'createAccount'])->name('dashboard.create-account.store');
    Route::get('/dashboard/account/{accountId}/members', [DashboardController::class, 'members'])->name('dashboard.members');
    Route::post('/dashboard/members/add', [DashboardController::class, 'addMember'])->name('dashboard.members.add');
    Route::patch('/dashboard/members/role', [DashboardController::class, 'updateMemberRole'])->name('dashboard.members.role');
    Route::delete('/dashboard/members/remove', [DashboardController::class, 'removeMember'])->name('dashboard.members.remove');
    Route::delete('/dashboard/account/delete-locale-records', [DashboardController::class, 'deleteLocaleRecords'])->name('dashboard.delete-locale-records');
    Route::delete('/dashboard/account/delete', [DashboardController::class, 'deleteAccount'])->name('dashboard.delete-account');
    Route::patch('/dashboard/account/toggle-public', [DashboardController::class, 'togglePublic'])->name('dashboard.toggle-public');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
