<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/products', function () {
    return view('pages.products');
})->name('products');

Route::get('/offers', function () {
    return view('pages.offers');
})->name('offers');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/wishlist', function () {
    return view('pages.wishlist');
})->name('wishlist');

Route::get('/offline', function () {
    return view('pages.offline');
})->name('offline');