<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Tambahkan baris baru ini, Boy:
Route::get('/sales', function () {
    return view('sales');
})->name('sales.index');

Route::get('/products', function () {
    return view('products');
})->name('products.index');

Route::get('/purchases', function () {
    return view('purchases');
})->name('purchases.index');

Route::get('/finances', function () {
    return view('finances');
})->name('finances.index');

// Jalur Web untuk Restock Barang
Route::get('/web-purchases', [App\Http\Controllers\PurchaseController::class, 'index'])->name('purchases.data');
Route::post('/web-purchases', [App\Http\Controllers\PurchaseController::class, 'store'])->name('purchases.store-action');

// Jalur Web untuk Transaksi Kasir Penjualan
Route::get('/web-sales', [App\Http\Controllers\SalesController::class, 'index'])->name('sales.data');
Route::post('/web-sales', [App\Http\Controllers\SalesController::class, 'store'])->name('sales.store-action');

// Jalur Web untuk Tambah Master Produk Baru
Route::post('/web-products', [App\Http\Controllers\ProductController::class, 'store'])->name('products.store-action');

// Jalur Web untuk Halaman Katalog Belanja Pembeli
Route::get('/katalog', function () {
    return view('katalog');
})->name('katalog.index');

// Jalur untuk memproses update data produk (Sengaja dibuat manual agar cocok dengan AJAX PUT kita)
Route::put('/web-products/{id}', [App\Http\Controllers\ProductController::class, 'update']);

// Jalur untuk menampilkan halaman form login (Tahap 2 yang tadi kita buat)
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLogin'])->name('login');

// Jalur untuk memproses data pas tombol "Masuk ke Sistem" diklik
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'prosesLogin'])->name('login.proses');


//KHUSUS
Route::get('/ganti-pw-pembeli', function() {
    \DB::table('users')->where('email', 'pembeli@gmail.com')->update([
        'password' => \Hash::make('pembeli123')
    ]);
    return "Password pembeli berhasil di-reset menjadi: pembeli123";
});

use App\Http\Controllers\Auth\LoginController;

// Rute untuk menampilkan halaman login & proses login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'prosesLogin'])->name('login.proses');

// INI JURUS KUNCINYA: Tambahkan rute logout yang hilang!
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rute halaman katalog belanja
Route::get('/katalog', function () {
    return view('katalog');
})->name('katalog');