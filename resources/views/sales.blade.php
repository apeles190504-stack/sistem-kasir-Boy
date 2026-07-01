@extends('layouts.app')

@section('title', 'Transaksi Kasir (POS)')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-cart-plus text-indigo-600"></i> Pilih Produk
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Nama Barang</label>
                    <select id="select-produk" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 transition">
                        <option value="">-- Pilih Barang di Toko --</option>
                        @foreach(\App\Models\Product::with('stock')->get() as $prod)
                            <option value="{{ $prod->id }}" data-nama="{{ $prod->nama_barang }}" data-harga="{{ $prod->harga_jual }}" data-stok="{{ $prod->stock->stok_bagus ?? 0 }}">
                                {{ $prod->kode_barang }} - {{ $prod->nama_barang }} (Stok: {{ $prod->stock->stok_bagus ?? 0 }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="button" id="btn-tambah-item" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold p-3 rounded-xl transition flex items-center justify-center gap-2 shadow-sm">
                        <i class="fa-solid fa-plus"></i> Tambah
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-basket-shopping text-indigo-600"></i> Keranjang Belanjaan
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 font-semibold text-xs uppercase tracking-wider border-b border-gray-100">
                            <th class="p-4">Nama Barang</th>
                            <th class="p-4 text-center" style="width: 120px;">Qty</th>
                            <th class="p-4">Harga Satuan</th>
                            <th class="p-4">Total</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="keranjang-item" class="text-gray-700 divide-y divide-gray-100 text-sm">
                        <tr id="keranjang-kosong">
                            <td colspan="5" class="p-8 text-center text-gray-400 italic">Belum ada barang di keranjang.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            <h3 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-receipt text-indigo-600"></i> Total & Pembayaran
            </h3>
            
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">No. Faktur</label>
                <input type="text" id="no_faktur" value="FKR-{{ time() }}" class="w-full p-2 bg-gray-100 font-mono text-sm border border-gray-200 rounded-lg readonly" readonly>
            </div>

            <div class="flex justify-between items-center bg-indigo-50 p-4 rounded-xl">
                <span class="text-sm font-semibold text-indigo-900">Total Akhir</span>
                <span id="label-total-akhir" class="text-2xl font-black text-indigo-600">Rp 0</span>
            </div>

            <hr class="border-gray-100">

            <div class="space-y-3 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Metode Pembayaran</label>
                    <select id="metode_pembayaran" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-indigo-500">
                        <option value="cash">Tunai (Cash)</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                        <option value="debt_customer">Bon / Hutang Pelanggan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Uang Dibayar (Rp)</label>
                    <input type="number" id="input-bayar" value="0" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-lg font-semibold text-gray-800 focus:outline-none focus:border-indigo-500">
                </div>
                <div class="flex justify-between items-center py-2 px-1">
                    <span class="font-medium text-gray-500">Kembalian:</span>
                    <span id="label-kembali" class="font-bold text-gray-800">Rp 0</span>
                </div>
            </div>

            <button type="button" id="btn-proses-transaksi" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3.5 rounded-xl transition shadow-md flex items-center justify-center gap-2 text-base">
                <i class="fa-solid fa-circle-check"></i> Selesaikan Transaksi
            </button>
        </div>
    </div>
</div>

<script>
    let keranjang = [];
    let subtotal = 0;

    const selectProduk = document.getElementById('select-produk');
    const btnTambahItem = document.getElementById('btn-tambah-item');
    const tableKeranjang = document.getElementById('keranjang-item');
    const labelTotalAkhir = document.getElementById('label-total-akhir');
    const inputBayar = document.getElementById('input-bayar');
    const labelKembali = document.getElementById('label-kembali');
    const btnProses = document.getElementById('btn-proses-transaksi');

    btnTambahItem.addEventListener('click', () => {
        const selected = selectProduk.options[selectProduk.selectedIndex];
        if (!selected.value) return alert('Pilih produk terlebih dahulu!');

        const id = selected.value;
        const nama = selected.getAttribute('data-nama');
        const harga = parseFloat(selected.getAttribute('data-harga'));
        const stokMax = parseInt(selected.getAttribute('data-stok'));

        const sisaItem = keranjang.find(item => item.product_id === id);
        if (sisaItem) {
            if (sisaItem.jumlah >= stokMax) return alert('Stok di toko tidak mencukupi!');
            sisaItem.jumlah++;
        } else {
            if (stokMax < 1) return alert('Stok produk ini sedang kosong!');
            keranjang.push({ product_id: id, nama_barang: nama, harga_satuan: harga, jumlah: 1, stok_max: stokMax });
        }

        renderKeranjang();
    });

    function renderKeranjang() {
        if (keranjang.length === 0) {
            tableKeranjang.innerHTML = `<tr id="keranjang-kosong"><td colspan="5" class="p-8 text-center text-gray-400 italic">Belum ada barang di keranjang.</td></tr>`;
            subtotal = 0;
            updateNominalTotal();
            return;
        }

        tableKeranjang.innerHTML = '';
        subtotal = 0;

        keranjang.forEach((item, index) => {
            const totalHargaItem = item.jumlah * item.harga_satuan;
            subtotal += totalHargaItem;

            tableKeranjang.innerHTML += `
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 font-medium text-gray-800">${item.nama_barang}</td>
                    <td class="p-4 text-center">
                        <input type="number" min="1" max="${item.stok_max}" value="${item.jumlah}" onchange="updateQty(${index}, this.value)" class="w-16 p-1 border rounded text-center bg-gray-50 font-semibold">
                    </td>
                    <td class="p-4">Rp ${item.harga_satuan.toLocaleString('id-ID')}</td>
                    <td class="p-4 font-semibold text-indigo-600">Rp ${totalHargaItem.toLocaleString('id-ID')}</td>
                    <td class="p-4 text-center">
                        <button onclick="hapusItem(${index})" class="text-rose-500 hover:text-rose-700 transition"><i class="fa-solid fa-trash-can"></i></button>
                    </td>
                </tr>
            `;
        });

        updateNominalTotal();
    }

    window.updateQty = function(index, value) {
        const qty = parseInt(value);
        if (qty > keranjang[index].stok_max) {
            alert('Jumlah melebihi stok yang tersedia!');
            keranjang[index].jumlah = keranjang[index].stok_max;
        } else if (qty < 1 || isNaN(qty)) {
            keranjang[index].jumlah = 1;
        } else {
            keranjang[index].jumlah = qty;
        }
        renderKeranjang();
    }

    window.hapusItem = function(index) {
        keranjang.splice(index, 1);
        renderKeranjang();
    }

    function updateNominalTotal() {
        labelTotalAkhir.innerText = `Rp ${subtotal.toLocaleString('id-ID')}`;
        hitungKembalian();
    }

    function hitungKembalian() {
        const bayar = parseFloat(inputBayar.value) || 0;
        const kembali = bayar - subtotal;
        
        if (kembali < 0) {
            labelKembali.innerText = `Rp 0 (Kurang: Rp ${Math.abs(kembali).toLocaleString('id-ID')})`;
            labelKembali.className = "font-bold text-rose-500";
        } else {
            labelKembali.innerText = `Rp ${kembali.toLocaleString('id-ID')}`;
            labelKembali.className = "font-bold text-emerald-600";
        }
    }

    inputBayar.addEventListener('input', hitungKembalian);

    btnProses.addEventListener('click', async () => {
        if (keranjang.length === 0) return alert('Keranjang belanja masih kosong!');
        
        const metode = document.getElementById('metode_pembayaran').value;
        const bayar = parseFloat(inputBayar.value) || 0;
        const kembali = bayar - subtotal;

        if (metode !== 'debt_customer' && kembali < 0) {
            return alert('Uang yang dibayarkan kurang!');
        }

        const dataTransaksi = {
            no_faktur: document.getElementById('no_faktur').value,
            tanggal_penjualan: new Date().toISOString().split('T')[0],
            subtotal: subtotal,
            total_akhir: subtotal,
            bayar: bayar,
            kembali: kembali,
            metode_pembayaran: metode,
            items: keranjang
        };

        try {
            // FIX FINAL: Dialihkan menembak ke rute web yang aman dari API block
            const response = await fetch('/web-sales', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    // Disisipkan CSRF token agar aman dari error mismatch
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify(dataTransaksi)
            });

            const result = await response.json();

            if (response.ok) {
                alert('🎉 Transaksi Berhasil Disimpan! Stok terpotong otomatis.');
                window.location.reload();
            } else {
                alert('Gagal: ' + result.message);
            }
        } catch (error) {
            console.error(error);
            alert('Terjadi kesalahan koneksi sistem.');
        }
    });
</script>
@endsection