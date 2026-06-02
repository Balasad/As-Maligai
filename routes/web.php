<?php

use Illuminate\Support\Facades\Route;

// Shared product data
$products = require app_path('Data/products.php');

Route::get('/', function () use ($products) {
    return view('pages.home', compact('products'));
})->name('home');

Route::get('/products', function () use ($products) {
    $categories = ['All', 'Paal/Thavir', 'Pulses', 'Masala', 'Oil', 'Biscuits', 'Rusk', 'Sweets', 'Soap', 'Daily Needs'];
    return view('pages.products', compact('products', 'categories'));
})->name('products');

Route::get('/products/{id}', function ($id) use ($products) {
    $product = $products[$id] ?? abort(404);
    // Related: same category, exclude current
    $related = collect($products)
        ->filter(fn($p) => $p['cat'] === $product['cat'] && $p['id'] !== $id)
        ->take(4)
        ->values()
        ->all();
    return view('pages.product', compact('product', 'related'));
})->name('product');

Route::get('/offers', function () {
    return view('pages.offers');
})->name('offers');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/wishlist', function () use ($products) {
    return view('pages.wishlist', compact('products'));
})->name('wishlist');

Route::get('/offline', function () {
    return view('pages.offline');
})->name('offline');
