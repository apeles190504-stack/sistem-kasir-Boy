@extends('layouts.app')

@section('title', 'Pembelian Stok (Restock)')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-truck-field text-indigo-600"></i> Form Restock Barang
        </h3>
        
        <form id="form-restock" class="space-y-4 text-sm">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">No. Nota Pembelian</label>
                <input type="text" id="no_nota" value="NTA-{{ time() }}" class="w-full p-2.5 bg-gray-100 font-mono border border-gray-200 rounded-lg" readonly>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Pilih Produk</label>
                <select id="product_id" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-indigo-500">
                    <option value="">-- Pilih Produk --</option>
                    @foreach(\App\Models\Product::all() as $prod)
                        <option value="{{ $prod->id }}" data-harga="{{ $prod->harga_beli }}" data-distributor="{{ $prod->distributor_id }}">
                            {{ $prod->kode_barang }} - {{ $prod->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Jumlah (Qty)</label>
                    <input type="number" id="jumlah" min="1" value="1" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-indigo-500 font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Harga Beli Pas (Rp)</label>
                    <input type="number" id="harga_satuan" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-indigo-500">
                </div>
            </div>

            <div class="bg-indigo-50 p-4 rounded-xl flex justify-between items-center">
                <span class="text-xs font-bold text-indigo-900 uppercase">Total Pengeluaran</span>
                <span id="label-total-bayar" class="text-xl font-black text-indigo-700">Rp 0</span>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition shadow-sm flex items-center justify-center gap-2">
                <i class="fa-solid fa-boxes-stacked"></i> Masukkan Stok
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-indigo-600"></i> Riwayat Restock Masuk
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 font-semibold text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="p-4">No. Nota / PO</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Total Biaya</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-100 text-sm">
                    @forelse(\App\Models\Purchase::orderBy('id', 'desc')->take(5)->get() as $pembelian)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 font-mono font-semibold text-gray-600">{{ $pembelian->no_po }}</td>
                        <td class="p-4">{{ $pembelian->tanggal_pembelian }}</td>
                        <td class="p-4 font-semibold text-rose-600">Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-8 text-center text-gray-400 italic">Belum ada riwayat restock.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const selectProduct = document.getElementById('product_id');
    const inputJumlah = document.getElementById('jumlah');
    const inputHarga = document.getElementById('harga_satuan');
    const labelTotal = document.getElementById('label-total-bayar');
    const formRestock = document.getElementById('form-restock');

    selectProduct.addEventListener('change', () => {
        const selected = selectProduct.options[selectProduct.selectedIndex];
        if(selected.value) {
            inputHarga.value = selected.getAttribute('data-harga');
            hitungTotal();
        }
    });

    function hitungTotal() {
        const qty = parseInt(inputJumlah.value) || 0;
        const harga = parseFloat(inputHarga.value) || 0;
        const total = qty * harga;
        labelTotal.innerText = `Rp ${total.toLocaleString('id-ID')}`;
    }

    inputJumlah.addEventListener('input', hitungTotal);
    inputHarga.addEventListener('input', hitungTotal);

    formRestock.addEventListener('submit', async (e) => {
        e.preventDefault();
        const qty = parseInt(inputJumlah.value);
        const harga = parseFloat(inputHarga.value);

        const selectedProduct = selectProduct.options[selectProduct.selectedIndex];
        const distributorId = selectedProduct.getAttribute('data-distributor');

        const data = {
            distributor_id: distributorId,
            no_nota: document.getElementById('no_nota').value,
            tanggal_pembelian: new Date().toISOString().split('T')[0],
            total_harga: qty * harga,
            metode_pembayaran: 'cash',
            items: [
                {
                    product_id: selectProduct.value,
                    jumlah: qty,
                    harga_satuan: harga
                }
            ]
        };

        try {
            const response = await fetch('/web-purchases', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    // Membaca token CSRF dari meta tag di atas
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify(data)
            });

            if (response.ok) {
                alert('🎉 Restock Berhasil! Stok barang bertambah dan Kas terpotong otomatis.');
                window.location.reload();
            } else {
                const err = await response.json();
                alert('Gagal: ' + err.message);
            }
        } catch (error) {
            alert('Terjadi kesalahan koneksi server.');
        }
    });
</script>
@endsection