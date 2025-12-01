<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

// ✅ GANTI JADI /products (dengan S)
Route::get('/products', [ProductController::class, 'index'])->name('product.index');

Route::get('/order/form', [OrdersController::class, 'form'])->name('order.form');
Route::post('/order/store', [OrdersController::class, 'store'])->name('order.store');
Route::get('/order/print/{id}', [OrdersController::class, 'print'])->name('order.print');

Route::post('/produk/store', [ProductController::class, 'store'])->name('produk.store');

Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// ✅ GANTI JADI /products (dengan S)
Route::get('/products/{id}/image', [ProductController::class, 'editImage'])->name('product.image');
Route::post('/products/{id}/image', [ProductController::class, 'updateImage'])->name('product.image.update');

Route::resource('categories', CategoryController::class);