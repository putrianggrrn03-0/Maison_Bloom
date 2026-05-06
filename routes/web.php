<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/login', function (Request $request) {
    return redirect()->route('user.home');
})->name('login.process');

Route::post('/register', function (Request $request) {
    return redirect()->route('user.home');
})->name('register.process');

Route::get('/user/home', fn() => view('user.home'))->name('user.home');
Route::get('/user/product', fn() => view('user.product'))->name('user.product');
Route::get('/user/riwayat', fn() => view('user.riwayat'))->name('user.riwayat');
Route::get('/user/keranjang', fn() => view('user.keranjang'))->name('user.keranjang');
Route::get('/payment', function () {
    return view('user.payment');
})->name('payment');

Route::prefix('admin')->group(function () {

    // DASHBOARD
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // USER
    Route::get('/user', function () {
        return view('admin.user');
    })->name('admin.user');

    // PRODUK
    Route::get('/product', function () {
        return view('admin.product');
    })->name('admin.product');

    // TRANSAKSI
    Route::get('/transaction', function () {
        return view('admin.transaction');
    })->name('admin.transaction');

    // LAPORAN
    Route::get('/report', function () {
        return view('admin.report');
    })->name('admin.report');

});