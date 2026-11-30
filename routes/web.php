<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    $products = \App\Models\Product::orderBy('category')
        ->orderBy('variant')
        ->get();

    return view('welcome', compact('products'));
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::middleware('auth')->post('/orders', [OrderController::class, 'store'])
    ->name('orders.store');
    Route::middleware('auth')->get('/orders', [OrderController::class, 'index'])
    ->name('orders.index');
    Route::middleware('auth')->get('/admin', [AdminController::class, 'index'])
    ->name('admin.dashboard');
    Route::middleware('auth')->patch('/admin/orders/{order}/status', [AdminController::class, 'updateStatus'])
    ->name('admin.orders.updateStatus');
    Route::middleware('auth')->patch('/admin/products/{product}/stock', [AdminController::class, 'updateStock'])
    ->name('admin.products.updateStock');