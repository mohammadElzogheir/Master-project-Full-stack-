<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\OrderController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/restaurants/{slug}', [RestaurantController::class, 'show'])->name('restaurants.show');

Route::get('/cart', function () {
    $cart  = session('cart', []);
    $total = collect($cart)->sum(fn ($r) => $r['price'] * $r['qty']);
    return view('cart', compact('cart','total'));
})->name('cart.view');

Route::post('/cart/add/{id}', function ($id) {
    $item = \App\Models\MenuItem::findOrFail($id);
    $cart = session('cart', []);
    if (!isset($cart[$id])) {
        $cart[$id] = ['name' => $item->name, 'price' => $item->price, 'qty' => 0];
    }
    $cart[$id]['qty'] += 1;
    session(['cart' => $cart]);
    return back();
})->name('cart.add');

Route::post('/cart/{id}/increase', function ($id) {
    $cart = session('cart', []);
    if (isset($cart[$id])) {
        $cart[$id]['qty'] += 1;
    }
    session(['cart' => $cart]);
    return back();
})->name('cart.increase');

Route::post('/cart/{id}/decrease', function ($id) {
    $cart = session('cart', []);
    if (isset($cart[$id])) {
        $cart[$id]['qty'] -= 1;
        if ($cart[$id]['qty'] <= 0) {
            unset($cart[$id]);
        }
    }
    session(['cart' => $cart]);
    return back();
})->name('cart.decrease');

Route::post('/cart/remove/{id}', function ($id) {
    $cart = session('cart', []);
    unset($cart[$id]);
    session(['cart' => $cart]);
    return back();
})->name('cart.remove');

Route::post('/cart/clear', function () {
    session()->forget('cart');
    return back();
})->name('cart.clear');

Route::middleware('auth')->group(function () {
    Route::post('/cart/checkout', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.mine');

    Route::resource('/admin/orders', OrderController::class)->except(['show']);
    Route::patch('/admin/orders/{order}/status', [OrderController::class,'updateStatus'])->name('orders.updateStatus');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

Route::get('/login', function () {
    return redirect()->route('home');
})->name('login');

Route::get('/register', function () {
    return redirect()->route('home');
})->name('register');
