<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Home route is defined in web.php
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/shop-categories', [PageController::class, 'categories'])->name('pages.categories');

// Shop Pages
Route::get('/shop', [PageController::class, 'shopAll'])->name('pages.shop');
Route::get('/shop-all', [PageController::class, 'shopAll'])->name('pages.shop-all');
Route::get('/shop/wear', [PageController::class, 'wear'])->name('pages.wear');
Route::get('/shop/walk', [PageController::class, 'walk'])->name('pages.walk');
Route::get('/shop/living', [PageController::class, 'living'])->name('pages.living');
Route::get('/shop/travel', [PageController::class, 'travel'])->name('pages.travel');

Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [PageController::class, 'cart'])->name('cart');
    Route::get('/cart/add', [PageController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart/remove/{id}', [PageController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/checkout', [PageController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/process', [PageController::class, 'processCheckout'])->name('checkout.process');
    
    // Favorites
    Route::get('/favorites', [PageController::class, 'favorites'])->name('favorites');
    Route::get('/favorites/add', [PageController::class, 'addFavorite'])->name('favorites.add');
    
    // Product Details
    Route::get('/product-details', [PageController::class, 'productDetails'])->name('product.details');
});

// Livewire Pages
Route::get('/contact', \App\Livewire\ContactPage::class)->name('pages.contact');
Route::get('/faq', \App\Livewire\FaqPage::class)->name('pages.faq');
Route::get('/store-locator', \App\Livewire\StoreLocatorPage::class)->name('pages.store-locator');
Route::get('/size-guide', \App\Livewire\SizeGuidePage::class)->name('pages.size-guide');
Route::get('/track-order', \App\Livewire\TrackOrderPage::class)->name('pages.track-order');
Route::get('/blog', \App\Livewire\BlogPage::class)->name('pages.blog');
