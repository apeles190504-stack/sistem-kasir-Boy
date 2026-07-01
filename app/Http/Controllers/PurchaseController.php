<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Stock;
use App\Models\Debt;
use App\Models\CashLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['items.product', 'distributor', 'debt'])->get();
        return response()->json([
            'status' => 'success',
            'data' => $purchases
        ], 200);
    }

    public function store(Request $request)
    {
        // Validasi input nota dan dicek keunikan kolom no_po di database
        $request->validate([
            'distributor_id'     => 'required|exists:distributors,id',
            'no_nota'            => 'required|string|unique:purchases,no_po', 
            'tanggal_pembelian'  => 'required|date',
            'total_harga'        => 'required|numeric|min:0',
            'metode_pembayaran'  => 'required|in:cash,debt', 
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.jumlah'     => 'required|integer|min:1',
            'items.*.harga_satuan'=> 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $statusPembayaran = $request->metode_pembayaran === 'debt' ? 'unpaid' : 'paid';

            // Insert data ke tabel purchases dengan map kolom yang sesuai database kamu
            $purchase = Purchase::create([
                'distributor_id'    => $request->distributor_id,
                'no_po'             => $request->no_nota, 
                'tanggal_pembelian' => $request->tanggal_pembelian,
                'subtotal'          => $request->total_harga,
                'diskon'            => 0,
                'pajak'             => 0,
                'total_harga'       => $request->total_harga,
                'status'            => 'completed',
                'status_pembayaran' => $statusPembayaran,
            ]);

            foreach ($request->items as $item) {
                $total_item_harga = $item['jumlah'] * $item['harga_satuan'];

                PurchaseItem::create([
                    'purchase_id'  => $purchase->id,
                    'product_id'   => $item['product_id'],
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'total_harga'  => $total_item_harga,
                ]);

                // Update stok barang di tabel stocks
                $stock = Stock::where('product_id', $item['product_id'])->first();
                if ($stock) {
                    $stock->stok_bagus += $item['jumlah'];
                    $stock->save();
                } else {
                    Stock::create([
                        'product_id' => $item['product_id'],
                        'stok_bagus' => $item['jumlah'],
                        'stok_rusak' => 0
                    ]);
                }
            }

            // Catat log Buku Kas atau Hutang
            if ($request->metode_pembayaran === 'debt') {
                Debt::create([
                    'purchase_id'  => $purchase->id,
                    'jumlah_hutang'=> $request->total_harga,
                    'sisa_hutang'  => $request->total_harga,
                    'jatuh_tempo'  => date('Y-m-d', strtotime($request->tanggal_pembelian . ' +30 days')),
                    'status'       => 'unpaid',
                ]);
            } else {
                $lastLedger = CashLedger::orderBy('id', 'desc')->first();
                $currentSaldo = $lastLedger ? $lastLedger->saldo_akhir : 0;

                CashLedger::create([
                    'tanggal'     => $request->tanggal_pembelian,
                    'tipe'        => 'out', 
                    'nominal'     => $request->total_harga,
                    'keterangan'  => "Restock Barang. No PO: {$request->no_nota}",
                    'saldo_akhir' => $currentSaldo - $request->total_harga,
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Restock berhasil disimpan!',
                'data'    => $purchase->load('items')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Transaksi Gagal: ' . $e->getMessage()
            ], 500);
        }
    }
}