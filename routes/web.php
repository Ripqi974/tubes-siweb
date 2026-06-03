<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Customer Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\ReservasiController;
use App\Http\Controllers\Customer\ResponseController;
use App\Http\Controllers\Customer\PromoController;
use App\Http\Controllers\Customer\StoreController;
use App\Http\Controllers\Customer\AboutController;
use App\Http\Controllers\Customer\TableController;
use App\Http\Controllers\Customer\MenuPdfController;
use App\Http\Controllers\Customer\InvoiceController;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminTableController;
use App\Http\Controllers\Admin\AdminStoreController;
use App\Http\Controllers\Admin\AdminAboutController;
use App\Http\Controllers\Admin\AdminReservasiController;
use App\Http\Controllers\Admin\AdminMenuController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPromoController;
use App\Http\Controllers\Admin\AdminResponseController;

/*
|--------------------------------------------------------------------------
| CUSTOMER ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'landing']);

Route::get('/home', [HomeController::class, 'home']);

Route::get('/menu', [MenuController::class, 'index']);

Route::get('/cart', [CartController::class, 'index']);

Route::post(
    '/cart/add/{id}',
    [CartController::class, 'add']
);

Route::delete(
    '/cart/remove/{id}',
    [CartController::class, 'remove']
);

/*
|--------------------------------------------------------------------------
| Checkout
|--------------------------------------------------------------------------
*/

Route::get(
    '/checkout',
    [CheckoutController::class, 'index']
);

Route::post(
    '/checkout',
    [CheckoutController::class, 'store']
);

/*
|--------------------------------------------------------------------------
| Reservasi
|--------------------------------------------------------------------------
*/

Route::get(
    '/reservasi',
    [ReservasiController::class, 'index']
);

Route::post(
    '/reservasi',
    [ReservasiController::class, 'store']
);

/*
|--------------------------------------------------------------------------
| Response
|--------------------------------------------------------------------------
*/

Route::get(
    '/response',
    [ResponseController::class, 'index']
);

Route::post(
    '/response',
    [ResponseController::class, 'store']
);

/*
|--------------------------------------------------------------------------
| Promo
|--------------------------------------------------------------------------
*/

Route::get(
    '/promo',
    [PromoController::class, 'index']
);

/*
|--------------------------------------------------------------------------
| About
|--------------------------------------------------------------------------
*/

Route::get(
    '/about',
    [AboutController::class, 'index']
);

/*
|--------------------------------------------------------------------------
| Store
|--------------------------------------------------------------------------
*/

Route::get(
    '/store',
    [StoreController::class, 'index']
);

/*
|--------------------------------------------------------------------------
| QR Table
|--------------------------------------------------------------------------
*/

Route::get(
    '/scan/{table}',
    [TableController::class, 'scan']
);

/*
|--------------------------------------------------------------------------
| PDF Menu
|--------------------------------------------------------------------------
*/

Route::get(
    '/menu/download/pdf',
    [MenuPdfController::class, 'download']
);

/*
|--------------------------------------------------------------------------
| Invoice
|--------------------------------------------------------------------------
*/

Route::get(
    '/invoice/{id}',
    [InvoiceController::class, 'download']
);

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [AdminDashboardController::class, 'index']
        )->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Menu
        |--------------------------------------------------------------------------
        */

        Route::resource(
            '/menu',
            AdminMenuController::class
        );

        /*
        |--------------------------------------------------------------------------
        | Orders
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/orders',
            [AdminOrderController::class, 'index']
        );

        Route::put(
            '/orders/{id}/status',
            [AdminOrderController::class, 'updateStatus']
        );

        /*
        |--------------------------------------------------------------------------
        | Reservasi
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/reservasi',
            [AdminReservasiController::class, 'index']
        );

        Route::put(
            '/reservasi/{id}',
            [AdminReservasiController::class, 'update']
        );

        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/response',
            [AdminResponseController::class, 'index']
        );

        /*
        |--------------------------------------------------------------------------
        | Promo
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/promo',
            [AdminPromoController::class, 'index']
        );

        Route::get(
            '/promo/create',
            [AdminPromoController::class, 'create']
        );

        Route::post(
            '/promo',
            [AdminPromoController::class, 'store']
        );

        Route::delete(
            '/promo/{id}',
            [AdminPromoController::class, 'destroy']
        );

        /*
        |--------------------------------------------------------------------------
        | About
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/about',
            [AdminAboutController::class, 'index']
        );

        Route::post(
            '/about',
            [AdminAboutController::class, 'update']
        );

        /*
        |--------------------------------------------------------------------------
        | Store
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/store',
            [AdminStoreController::class, 'index']
        );

        Route::get(
            '/store/create',
            [AdminStoreController::class, 'create']
        );

        Route::post(
            '/store',
            [AdminStoreController::class, 'store']
        );

        Route::delete(
            '/store/{id}',
            [AdminStoreController::class, 'destroy']
        );

        /*
        |--------------------------------------------------------------------------
        | QR Table
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/table',
            [AdminTableController::class, 'index']
        );

        Route::post(
            '/table/generate',
            [AdminTableController::class, 'generate']
        );

        /*
        |--------------------------------------------------------------------------
        | Report PDF
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/report/pdf',
            [AdminReportController::class, 'download']
        );
    });

/*
|--------------------------------------------------------------------------
| PROFILE ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');
});

require __DIR__ . '/auth.php';