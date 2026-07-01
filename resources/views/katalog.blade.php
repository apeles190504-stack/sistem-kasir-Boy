@extends('layouts.app')

@section('title', 'B E L A N J A  M U R A H')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- TOPBAR KATALOG DINAMIS (FIX LOGOUT PEMBELI) -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
    <div>
        <h2 class="text-xl font-black text-gray-800">Katalog Belanja Syalomita</h2>
        <p class="text-xs text-gray-500 mt-0.5">
            Selamat datang, <span class="font-bold text-indigo-600">{{ Auth::user()->name ?? 'Pelanggan' }}</span> 
            <span class="ml-1 bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Pelanggan</span>
        </p>
    </div>
    
    <!-- Tombol Logout Terintegrasi -->
    <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah kamu ingin keluar dari katalog belanja?')">
        @csrf
        <button type="submit" class="w-full sm:w-auto bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold px-4 py-2.5 rounded-xl transition flex items-center justify-center gap-2 text-sm border border-rose-100 shadow-sm">
            <i class="fa-solid fa-right-from-bracket"></i> Keluar (Logout)
        </button>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6 h-fit">
        @foreach(\App\Models\Product::with('stock')->get() as $prod)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition flex flex-col justify-between">
            <div class="h-48 bg-gray-100 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('assets/images/products/' . ($prod->gambar ?? 'default.jpg')) }}" 
                     alt="{{ $prod->nama_barang }}" 
                     class="w-full h-full object-cover"
                     onerror="this.onerror=null;this.src='{{ asset('assets/images/products/minyak.jpg') }}';">
            </div>
            
            <div class="p-5 space-y-3">
                <div>
                    <span class="text-xs font-mono text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded font-semibold">{{ $prod->kode_barang }}</span>
                    <h4 class="text-lg font-bold text-gray-800 mt-1">{{ $prod->nama_barang }}</h4>
                </div>
                
                <div class="flex justify-between items-center">
                    <span class="text-xl font-black text-emerald-600">Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}</span>
                    <span class="text-xs text-gray-500 font-medium">Stok: {{ $prod->stock->stok_bagus ?? 0 }} pcs</span>
                </div>

                <button onclick="tambahKeKeranjang('{{ $prod->id }}', '{{ $prod->nama_barang }}', {{ $prod->harga_jual }}, {{ $prod->stock->stok_bagus ?? 0 }})" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl transition flex items-center justify-center gap-2 shadow-sm text-sm">
                    <i class="fa-solid fa-cart-plus"></i> Tambah ke Keranjang
                </button>
            </div>
        </div>
        @endforeach
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit space-y-4">
        <h3 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-3 flex items-center gap-2">
            <i class="fa-solid fa-basket-shopping text-indigo-600"></i> Keranjang Saya
        </h3>

        <div id="katalog-keranjang" class="divide-y divide-gray-100 max-h-60 overflow-y-auto text-sm">
            <p class="text-center text-gray-400 italic py-6">Belum ada barang dipilih.</p>
        </div>

        <div class="flex justify-between items-center bg-indigo-50 p-4 rounded-xl">
            <span class="text-sm font-semibold text-indigo-900">Total Bayar</span>
            <span id="total-belanja" class="text-xl font-black text-indigo-600">Rp 0</span>
        </div>

        <button id="btn-checkout" onclick="prosesCheckout()" 
                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3.5 rounded-xl transition shadow-md flex items-center justify-center gap-2 text-base">
            <i class="fa-solid fa-cash-register"></i> Selesai & Kirim Order (Checkout)
        </button>
    </div>
</div>

<script>
    let keranjangKatalog = [];

    function tambahKeKeranjang(id, nama, harga, stokMax) {
        if (stokMax < 1) return alert('Maaf, stok barang sedang kosong!');

        const itemExist = keranjangKatalog.find(item => item.product_id === id);
        if (itemExist) {
            if (itemExist.jumlah >= stokMax) return alert('Jumlah melebihi stok yang tersedia!');
            itemExist.jumlah++;
        } else {
            keranjangKatalog.push({ product_id: id, nama_barang: nama, harga_satuan: harga, jumlah: 1, stok_max: stokMax });
        }
        renderKeranjangKatalog();
    }

    function renderKeranjangKatalog() {
        const wadah = document.getElementById('katalog-keranjang');
        const labelTotal = document.getElementById('total-belanja');
        
        if (keranjangKatalog.length === 0) {
            wadah.innerHTML = `<p class="text-center text-gray-400 italic py-6">Belum ada barang dipilih.</p>`;
            labelTotal.innerText = 'Rp 0';
            return;
        }

        wadah.innerHTML = '';
        let total = 0;

        keranjangKatalog.forEach((item, index) => {
            const sub = item.jumlah * item.harga_satuan;
            total += sub;

            wadah.innerHTML += `
                <div class="flex justify-between items-center py-3">
                    <div>
                        <p class="font-semibold text-gray-800">${item.nama_barang}</p>
                        <p class="text-xs text-gray-400">Rp ${item.harga_satuan.toLocaleString('id-ID')} x ${item.jumlah}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-bold text-indigo-600">Rp ${sub.toLocaleString('id-ID')}</span>
                        <button onclick="hapusItemKatalog(${index})" class="text-rose-500 text-xs"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
            `;
        });

        labelTotal.innerText = `Rp ${total.toLocaleString('id-ID')}`;
    }

    function hapusItemKatalog(index) {
        keranjangKatalog.splice(index, 1);
        renderKeranjangKatalog();
    }

    async function prosesCheckout() {
        if (keranjangKatalog.length === 0) return alert('Keranjang belanja masih kosong!');
        
        let subtotal = 0;
        keranjangKatalog.forEach(item => subtotal += (item.jumlah * item.harga_satuan));

        const dataTransaksi = {
            no_faktur: 'WEB-' + Date.now(),
            tanggal_penjualan: new Date().toISOString().split('T')[0],
            subtotal: subtotal,
            total_akhir: subtotal,
            bayar: subtotal,
            kembali: 0,
            metode_pembayaran: 'cash',
            items: keranjangKatalog
        };

        try {
            const response = await fetch('/web-sales', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify(dataTransaksi)
            });

            if (response.ok) {
                alert('🎉 Checkout Berhasil! Pesanan kamu sudah masuk ke sistem dapur Syalomita Catering.');
                keranjangKatalog = [];
                window.location.reload();
            } else {
                const result = await response.json();
                alert('Gagal: ' + result.message);
            }
        } catch (error) {
            alert('Terjadi kesalahan koneksi sistem.');
        }
    }
</script>
@endsection