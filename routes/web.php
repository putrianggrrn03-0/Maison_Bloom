<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('index');
})->name('landing');

/*
|--------------------------------------------------------------------------
| REDIRECT ROLE
|--------------------------------------------------------------------------
*/

Route::get('/redirect', function () {

    if (Auth::user()->role == 'admin') {
        return redirect('/admin/dashboard');
    }

    return redirect('/home');

})->middleware('auth');

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/user/home', function () {
        return view('user.home');
    })->name('user.home');

    Route::get(
        '/user/product',
        [ProductController::class, 'index']
    )->name('user.product');

    Route::get(
        '/user/keranjang',
        [KeranjangController::class, 'index']
    )->name('user.keranjang');

    Route::post(
        '/user/keranjang/tambah/{id}',
        [KeranjangController::class, 'tambah']
    )->name('user.keranjang.tambah');

    Route::delete(
        '/user/keranjang/hapus/{id}',
        [KeranjangController::class, 'hapus']
    )->name('user.keranjang.hapus');

    Route::delete(
        '/user/keranjang/hapus/{id}',
        [KeranjangController::class, 'hapus']
    )->name('user.keranjang.hapus');

    Route::post(
        '/user/keranjang/tambah-jumlah/{id}',
        [KeranjangController::class, 'tambahJumlah']
    )->name('user.keranjang.tambahJumlah');

    Route::post(
        '/user/keranjang/kurang/{id}',
        [KeranjangController::class, 'kurang']
    )->name('user.keranjang.kurang');

    Route::get(
        '/user/payment',
        [PaymentController::class, 'index']
    )->name('user.payment');

    Route::post(
        '/user/payment/proses',
        [PaymentController::class, 'proses']
    )->name('user.payment.proses');

    Route::post(
        '/user/beli/{id}',
        [PaymentController::class, 'beliLangsung']
    )->name('user.beli');

    Route::get('/user/profil', function () {
        return view('user.profil');
    })->name('user.profil');

    Route::get(
        '/user/riwayat',
        [PaymentController::class, 'riwayat']
    )->name('user.riwayat');

    Route::get(
        '/user/invoice/{id}',
        [PaymentController::class, 'invoice']
    )->name('user.invoice');

    Route::get(
        '/user/payment/cancel',
        [PaymentController::class, 'cancel']
    )->name('user.payment.cancel');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {


    Route::get(
        '/admin/product',
        [AdminProductController::class, 'index']
    )
        ->name('admin.product');

    Route::post(
        '/admin/product/store',
        [AdminProductController::class, 'store']
    )
        ->name('admin.product.store');

    Route::post(
        '/admin/product/update/{id}',
        [AdminProductController::class, 'update']
    )
        ->name('admin.product.update');

    Route::post(
        '/admin/product/delete/{id}',
        [AdminProductController::class, 'destroy']
    )
        ->name('admin.product.destroy');

    Route::get(
        '/admin/dashboard',
        [AdminController::class, 'dashboard']
    )->name('admin.dashboard');

    Route::get(
        '/admin/transaksi',
        [AdminController::class, 'transaksi']
    )->name('admin.transaksi');

    Route::post(
        '/admin/transaksi/status/{id}',
        [AdminController::class, 'updateStatus']
    )->name('admin.transaksi.status');
});

/*
|--------------------------------------------------------------------------
| PROFILE BAWAAN BREEZE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::post(
    '/keranjang/tambah-jumlah/{id}',
    [KeranjangController::class, 'tambahJumlah']
);

Route::post(
    '/keranjang/kurang/{id}',
    [KeranjangController::class, 'kurang']
);
/*
|--------------------------------------------------------------------------
| AUTH BAWAAN BREEZE
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';