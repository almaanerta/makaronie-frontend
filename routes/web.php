
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;

// ===============================
// HALAMAN UTAMA
// ===============================

Route::get('/', function () {
    try {
        $response = Http::timeout(10)->get(
            config('services.makaronie_api.url') . '/products'
        );

        if ($response->successful()) {
            $apiProducts = $response->json('data', []);

            $products = collect($apiProducts)->flatMap(function ($product) {
                return collect($product['variants'] ?? [])->map(function ($variant) use ($product) {
                    return (object) [
                        'id' => $variant['id'],
                        'name' => $product['name'],
                        'category' => $product['category']['name'] ?? '',
                        'variant' => $variant['flavor'],
                        'price' => $variant['price'] ?? $product['price'],
                        'stock' => $variant['stock'],
                    ];
                });
            });
        } else {
            $products = collect();
        }
    } catch (\Exception $e) {
        $products = collect();
    }

    return view('welcome', compact('products'));
});

// ===============================
// DASHBOARD BAWAAN
// ===============================

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ===============================
// PROFILE
// ===============================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ===============================
// AUTH
// ===============================

require __DIR__.'/auth.php';

// ===============================
// WILAYAH
// ===============================

Route::get('/wilayah/provinces', [CheckoutController::class, 'provinces']);

Route::get('/wilayah/regencies/{code}', [CheckoutController::class, 'regencies']);

// ===============================
// KERANJANG DAN CHECKOUT
// ===============================

Route::middleware('auth')->group(function () {

    Route::get('/cart', [CartController::class, 'index']);

    Route::post('/cart', [CartController::class, 'store']);

    Route::put('/cart/{item}', [CartController::class, 'update']);

    Route::delete('/cart/{item}', [CartController::class, 'destroy']);

    Route::get('/shipping/options', [CheckoutController::class, 'shippingOptions']);

    Route::post('/checkout', [CheckoutController::class, 'store']);

    Route::post('/orders/{order}/pay', [CheckoutController::class, 'pay']);
    
    Route::post('/orders/{order}/sync', [CheckoutController::class, 'sync'])
    ->name('orders.sync');
});

// ===============================
// PESANAN CUSTOMER
// ===============================

Route::middleware('auth')->group(function () {

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

});

// ===============================
// HALAMAN ADMIN
// ===============================

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/', [AdminController::class, 'index'])
            ->name('dashboard');

        // Produk
        Route::get('/products', [AdminController::class, 'products'])
            ->name('products.index');

        // Kategori
        Route::get('/categories', [AdminController::class, 'categories'])
            ->name('categories.index');

        // Harga dan stok
        Route::get('/stock', [AdminController::class, 'stock'])
            ->name('stock.index');

        // Pesanan
        Route::get('/orders', [AdminController::class, 'orders'])
            ->name('orders.index');

        Route::get('/orders/{order}', [AdminController::class, 'showOrder'])
            ->name('orders.show');

        Route::put('/orders/{order}/shipping', [AdminController::class, 'updateShipping'])
            ->name('orders.updateShipping');

        // Pembayaran
        Route::get('/payments', [AdminController::class, 'payments'])
            ->name('payments.index');

        // Kurir
        Route::get('/couriers', [AdminController::class, 'couriers'])
            ->name('couriers.index');

    });
