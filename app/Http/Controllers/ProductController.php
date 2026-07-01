<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // 1. Menampilkan semua data produk beserta info stoknya
    public function index()
    {
        $products = Product::with('stock', 'distributor')->get();
        return response()->json([
            'status' => 'success',
            'data' => $products
        ], 200);
    }

    // 2. Menyimpan produk baru & otomatis membuat baris stok awal (0)
    public function store(Request $request)
    {
        $request->validate([
            'distributor_id' => 'required|exists:distributors,id',
            'kode_barang'    => 'required|string|unique:products,kode_barang',
            'nama_barang'    => 'required|string',
            'gambar'         => 'required|string', // Validasi input nama gambar
            'harga_beli'     => 'required|numeric|min:0',
            'harga_jual'     => 'required|numeric|min:0',
        ]);

        // Hitung otomatis profit margin sebelum disimpan
        $profit_margin = $request->harga_jual - $request->harga_beli;

        // Gunakan Database Transaction supaya aman dari error
        DB::beginTransaction();
        try {
            // Insert ke tabel products dengan field gambar
            $product = Product::create([
                'distributor_id' => $request->distributor_id,
                'kode_barang'    => $request->kode_barang,
                'nama_barang'    => $request->nama_barang,
                'gambar'         => $request->gambar, // Menyimpan nama file gambar
                'harga_beli'     => $request->harga_beli,
                'harga_jual'     => $request->harga_jual,
                'profit_margin'  => $profit_margin,
            ]);

            // Otomatis daftarkan ke tabel stock dengan nilai awal 0
            Stock::create([
                'product_id' => $product->id,
                'stok_bagus' => 0,
                'stok_rusak' => 0,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Produk dan Stok Awal berhasil dibuat!',
                'data'    => $product->load('stock')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan produk: ' . $e->getMessage()
            ], 500);
        }
    }

    // 3. Menampilkan detail satu produk
    public function show($id)
    {
        $product = Product::with('stock', 'distributor')->find($id);

        if (!$product) {
            return response()->json(['status' => 'error', 'message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $product], 200);
    }

    // 4. Update data produk & hitung ulang profit margin
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['status' => 'error', 'message' => 'Produk tidak ditemukan'], 404);
        }

        $request->validate([
            'distributor_id' => 'required|exists:distributors,id',
            'kode_barang'    => 'required|string|unique:products,kode_barang,' . $id,
            'nama_barang'    => 'required|string',
            'gambar'         => 'required|string', // Validasi gambar saat update
            'harga_beli'     => 'required|numeric|min:0',
            'harga_jual'     => 'required|numeric|min:0',
        ]);

        $profit_margin = $request->harga_jual - $request->harga_beli;

        $product->update([
            'distributor_id' => $request->distributor_id,
            'kode_barang'    => $request->kode_barang,
            'nama_barang'    => $request->nama_barang,
            'gambar'         => $request->gambar, // Mengupdate data gambar
            'harga_beli'     => $request->harga_beli,
            'harga_jual'     => $request->harga_jual,
            'profit_margin'  => $profit_margin,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data produk berhasil diperbarui!',
            'data'    => $product
        ], 200);
    }

    // 5. Hapus produk
    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['status' => 'error', 'message' => 'Produk tidak ditemukan'], 404);
        }

        try {
            $product->delete();
            return response()->json(['status' => 'success', 'message' => 'Produk berhasil dihapus!'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menghapus! Produk ini kemungkinan sudah memiliki riwayat transaksi.'
            ], 400);
        }
    }
}