<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\ReservasiController;
use App\Http\Controllers\Customer\ResponseController;
use App\Http\Controllers\Customer\PromoController;
use App\Http\Controllers\Customer\StoreController;

use App\Http\Controllers\Admin\AdminMenuController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPromoController;

/*
|--------------------------------------------------------------------------
| Customer Route
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'landing']);

Route::get('/home', [HomeController::class, 'home']);

Route::get('/menu', [MenuController::class, 'index']);

Route::get('/cart', [CartController::class, 'index']);

Route::get('/checkout', [CheckoutController::class, 'index']);

Route::get('/reservasi', [ReservasiController::class, 'index']);

Route::post('/reservasi', [ReservasiController::class, 'store']);

Route::get('/response', [ResponseController::class, 'index']);

Route::get('/promo', [PromoController::class, 'index']);

Route::get('/about', [HomeController::class, 'about']);

Route::get('/store', [StoreController::class, 'index']);

Route::get('/cart', [CartController::class, 'index']);

Route::post('/cart/add/{id}', [CartController::class, 'add']);

Route::delete('/cart/remove/{id}', [CartController::class, 'remove']);

/*
|--------------------------------------------------------------------------
| Admin Route
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [AdminMenuController::class, 'index'])
        ->name('dashboard');

    Route::resource('/admin/menu', AdminMenuController::class);

    Route::resource('/admin/orders', AdminOrderController::class);

    Route::resource('/admin/promo', AdminPromoController::class);

});

/*
|--------------------------------------------------------------------------
| Profile Route
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';