<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\IsAdmin;

Route::middleware(['auth'])->group(function () {
    // Only Admin can manage products and orders
    Route::middleware([IsAdmin::class])->group(function () {
        Route::get('products', [ProductController::class, 'index'])->name('products.index');
        Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        
        // Orders Management
        Route::get('orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('admin.orders.index');
        Route::get('orders/{order}', [\App\Http\Controllers\OrderController::class, 'show'])->name('admin.orders.show');
        // Users Management
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    });
});

// Normal users (and guests) can view individual products
Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');