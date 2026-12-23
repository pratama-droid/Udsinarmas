
<?php

use App\Http\Controllers\{
    AuthController,
    DashboardController,
    PosController,
    ProductController,
    ReportController,
    StockInController
};

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Login
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

/*
|--------------------------------------------------------------------------
| Halaman yang membutuhkan Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard utama
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Redirect /home ke dashboard
    Route::get('/home', function () {
        return redirect()->route('dashboard');
    })->name('home');

    /*
    |--------------------------------------------------------------------------
    | Data Sparepart / Produk
    |--------------------------------------------------------------------------
    */

    Route::get('/products/find', [ProductController::class, 'find'])
        ->name('products.find');

    Route::get('/products/search', [ProductController::class, 'search'])
        ->name('products.search');

    Route::resource('/products', ProductController::class)
        ->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | Barang Masuk
    |--------------------------------------------------------------------------
    */

    Route::get('/stok-masuk', [StockInController::class, 'index'])
        ->name('stock-in.index');

    Route::get('/stok-masuk/create', [StockInController::class, 'create'])
        ->name('stock-in.create');

    Route::post('/stok-masuk', [StockInController::class, 'store'])
        ->name('stock-in.store');

    /*
    |--------------------------------------------------------------------------
    | Kasir / Point of Sale
    |--------------------------------------------------------------------------
    */

    Route::get('/pos', [PosController::class, 'index'])
        ->name('pos.index');

    Route::post('/pos/checkout', [PosController::class, 'checkout'])
        ->name('pos.checkout');

    Route::get('/pos/struk/{sale}', [PosController::class, 'receipt'])
        ->name('pos.receipt');

    /*
    |--------------------------------------------------------------------------
    | Laporan
    |--------------------------------------------------------------------------
    */

    Route::get('/laporan/stok', [ReportController::class, 'stok'])
        ->name('reports.stok');

    Route::get('/laporan/penjualan', [ReportController::class, 'penjualan'])
        ->name('reports.penjualan');

    Route::get('/laporan/barang-masuk', [ReportController::class, 'barangMasuk'])
        ->name('reports.barang-masuk');

});
