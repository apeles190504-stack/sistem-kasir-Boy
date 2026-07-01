<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\FinanceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==================== ROUTE PRODUK & STOK ====================
Route::apiResource('products', ProductController::class);


// ==================== ROUTE PEMBELIAN (MASUK BARANG) ====================
Route::get('purchases', [PurchaseController::class, 'index']);
Route::post('purchases', [PurchaseController::class, 'store']);
Route::get('purchases/{id}', [PurchaseController::class, 'show']);


// ==================== ROUTE KASIR PENJUALAN ====================
Route::get('sales', [SalesController::class, 'index']);
Route::post('sales', [SalesController::class, 'store']);
Route::get('sales/{id}', [SalesController::class, 'show']);


// ==================== ROUTE KEUANGAN (FINANCE) ====================
// Alur Hutang Toko
Route::get('finance/debts', [FinanceController::class, 'debtIndex']);
Route::post('finance/debts/{id}/pay', [FinanceController::class, 'payDebt']);

// Alur Piutang Pelanggan
Route::get('finance/receivables', [FinanceController::class, 'receivableIndex']);
Route::post('finance/receivables/{id}/pay', [FinanceController::class, 'receivePayment']);

// Alur Buku Kas Utama
Route::get('finance/cash-ledger', [FinanceController::class, 'cashLedgerIndex']);