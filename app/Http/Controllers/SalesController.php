<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Stock;
use App\Models\Receivable;
use App\Models\CashLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    // 1. Menampilkan semua riwayat penjualan kasir beserta detail barangnya
    public function index()
    {
        $sales = Sale::with(['items.product', 'receivable'])->get();
        return response()->json([
            'status' => 'success',
            'data' => $sales
        ], 200);
    }

    // 2. Transaksi Kasir Baru (Otomatis Potong Stok, Catat Piutang/Buku Kas)
    public function store(Request $request)
    {
        // Validasi input kasir
        $request->validate([
            'no_faktur'          => 'required|string|unique:sales,no_faktur',
            'tanggal_penjualan'  => 'required|date',
            'subtotal'           => 'required|numeric|min:0',
            'diskon'             => 'nullable|numeric|min:0',
            'pajak'              => 'nullable|numeric|min:0',
            'total_akhir'        => 'required|numeric|min:0',
            'bayar'              => 'required|numeric|min:0',
            'kembali'            => 'required|numeric',
            'metode_pembayaran'  => 'required|in:cash,transfer,qris,debt_customer', // debt_customer = Pelanggan Ngutang/Bon
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.jumlah'     => 'required|integer|min:1',
            'items.*.harga_satuan'=> 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // A. Simpan data utama ke tabel sales
            $sale = Sale::create([
                'no_faktur'         => $request->no_faktur,
                'tanggal_penjualan' => $request->tanggal_penjualan,
                'subtotal'          => $request->subtotal,
                'diskon'            => $request->diskon ?? 0,
                'pajak'             => $request->pajak ?? 0,
                'total_akhir'       => $request->total_akhir,
                'bayar'             => $request->bayar,
                'kembali'           => $request->kembali,
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            // B. Looping item belanjaan: Simpan detail & Potong Stok
            foreach ($request->items as $item) {
                $total_item_harga = $item['jumlah'] * $item['harga_satuan'];

                // Cek ketersediaan stok terlebih dahulu
                $stock = Stock::where('product_id', $item['product_id'])->first();
                if (!$stock || $stock->stok_bagus < $item['jumlah']) {
                    // Jika stok tidak cukup, batalkan semua proses (Rollback)
                    throw new \Exception("Stok untuk Produk ID {$item['product_id']} tidak mencukupi atau habis!");
                }

                // Insert ke sale_items
                SaleItem::create([
                    'sale_id'      => $sale->id,
                    'product_id'   => $item['product_id'],
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'total_harga'  => $total_item_harga,
                ]);

                // OTOMATISASI 1: Potong jumlah stok bagus di gudang/toko
                $stock->stok_bagus -= $item['jumlah'];
                $stock->save();
            }

            // OTOMATISASI 2: Jika metode pembayaran adalah 'debt_customer' (Bon/Piutang)
            if ($request->metode_pembayaran === 'debt_customer') {
                // Sisa piutang dihitung dari total_akhir dikurangi uang yang dibayarkan di awal (jika ada DP)
                $sisa_piutang = $request->total_akhir - $request->bayar;

                if ($sisa_piutang > 0) {
                    Receivable::create([
                        'sale_id'        => $sale->id,
                        'jumlah_piutang' => $sisa_piutang,
                        'sisa_piutang'   => $sisa_piutang,
                        'jatuh_tempo'    => date('Y-m-d', strtotime($request->tanggal_penjualan . ' +14 days')), // Default bon 14 hari
                        'status'         => 'unpaid',
                    ]);
                }
            } else {
                // OTOMATISASI 3: Jika dibayar cash/lunas langsung, uang otomatis masuk ke Buku Kas (Cash Ledger)
                // Ambil saldo terakhir di cash_ledgers
                $lastLedger = CashLedger::orderBy('id', 'desc')->first();
                $currentSaldo = $lastLedger ? $lastLedger->saldo_akhir : 0;
                
                // Nominal uang masuk yang murni diterima kasir
                $uang_masuk = $request->total_akhir; 

                CashLedger::create([
                    'tanggal'     => $request->tanggal_penjualan,
                    'tipe'        => 'in', // Uang Masuk
                    'nominal'     => $uang_masuk,
                    'keterangan'  => "Penjualan Kasir No. Faktur: {$request->no_faktur}",
                    'saldo_akhir' => $currentSaldo + $uang_masuk,
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Transaksi kasir berhasil! Stok dipotong otomatis dan pembukuan diperbarui.',
                'data'    => $sale->load('items', 'receivable')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Transaksi Gagal: ' . $e->getMessage()
            ], 400);
        }
    }

    // 3. Melihat detail satu nota penjualan
    public function show($id)
    {
        $sale = Sale::with(['items.product', 'receivable'])->find($id);
        if (!$sale) {
            return response()->json(['status' => 'error', 'message' => 'Nota tidak ditemukan'], 404);
        }
        return response()->json(['status' => 'success', 'data' => $sale], 200);
    }
}