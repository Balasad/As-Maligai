<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ─── Helper: load products merged with any admin overrides ──────
function loadProducts(): array
{
    $base      = require app_path('Data/products.php');
    $overrides = [];

    $path = storage_path('app/product_overrides.json');
    if (file_exists($path)) {
        $overrides = json_decode(file_get_contents($path), true) ?? [];
    }

    foreach ($overrides as $id => $changes) {
        if (isset($base[$id])) {
            $base[$id] = array_merge($base[$id], $changes);
        }
    }

    return $base;
}

// ═══════════════════════════════════════════════════════════════
// PUBLIC ROUTES
// ═══════════════════════════════════════════════════════════════

Route::get('/', function () {
    return view('pages.home', ['products' => loadProducts()]);
})->name('home');

Route::get('/products', function () {
    $categories = ['All','Paal/Thavir','Pulses','Masala','Oil','Biscuits','Rusk','Sweets','Soap','Daily Needs'];
    return view('pages.products', ['products' => loadProducts(), 'categories' => $categories]);
})->name('products');

Route::get('/products/{id}', function ($id) {
    $products = loadProducts();
    $product  = $products[$id] ?? abort(404);
    $related  = collect($products)
        ->filter(fn($p) => $p['cat'] === $product['cat'] && $p['id'] !== $id)
        ->take(4)->values()->all();
    return view('pages.product', compact('product', 'related'));
})->name('product');

Route::get('/offers',  fn() => view('pages.offers'))->name('offers');
Route::get('/contact', fn() => view('pages.contact'))->name('contact');
Route::get('/offline', fn() => view('pages.offline'))->name('offline');

Route::get('/wishlist', function () {
    return view('pages.wishlist', ['products' => loadProducts()]);
})->name('wishlist');

// ═══════════════════════════════════════════════════════════════
// ADMIN ROUTES
// ═══════════════════════════════════════════════════════════════

// Login
Route::get('/admin/login', fn() => view('admin.login'))->name('admin.login');

Route::post('/admin/login', function (Request $request) {
    if ($request->password === env('ADMIN_PASSWORD', 'asmaligai123')) {
        session(['admin_logged_in' => true]);
        return redirect()->route('admin.dashboard');
    }
    return back()->withErrors(['password' => 'Wrong password. Try again!']);
})->name('admin.login.post');

Route::post('/admin/logout', function () {
    session()->forget('admin_logged_in');
    return redirect()->route('admin.login');
})->name('admin.logout');

// Protected admin pages
Route::middleware(\App\Http\Middleware\AdminAuth::class)->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard', ['products' => loadProducts()]);
    })->name('admin.dashboard');

    Route::post('/admin/product/{id}', function (Request $request, $id) {
        $path      = storage_path('app/product_overrides.json');
        $overrides = file_exists($path) ? (json_decode(file_get_contents($path), true) ?? []) : [];

        $overrides[$id] = array_filter([
            'price'      => $request->price !== null ? (int) $request->price : null,
            'in_stock'   => $request->in_stock,
            'badge'      => $request->badge,
            'bc'         => match($request->badge) {
                'Bestseller ⭐'  => 'bg-amber-100 text-amber-700',
                'Fresh Today 🌿' => 'bg-green-100 text-green-700',
                'Low Stock ⚠️'  => 'bg-red-100 text-red-600',
                default          => '',
            },
            'price_type' => $request->price_type,
        ], fn($v) => $v !== null);

        file_put_contents($path, json_encode($overrides, JSON_PRETTY_PRINT));

        return back()->with('success', 'Product updated!');
    })->name('admin.update');

    Route::post('/admin/reset/{id}', function ($id) {
        $path      = storage_path('app/product_overrides.json');
        $overrides = file_exists($path) ? (json_decode(file_get_contents($path), true) ?? []) : [];
        unset($overrides[$id]);
        file_put_contents($path, json_encode($overrides, JSON_PRETTY_PRINT));
        return back()->with('success', 'Reset to original!');
    })->name('admin.reset');

});
