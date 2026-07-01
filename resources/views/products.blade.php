@extends('layouts.app')

@section('title', 'Manajemen Data Produk')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Daftar Produk & Inventori</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data master barang, harga beli, harga jual, dan gambar katalog.</p>
        </div>
        <button onclick="bukaModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl transition flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-plus"></i> Tambah Produk Baru
        </button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 font-semibold text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="p-4">Gambar</th>
                        <th class="p-4">SKU / Kode</th>
                        <th class="p-4">Nama Barang</th>
                        <th class="p-4">Harga Beli</th>
                        <th class="p-4">Harga Jual</th>
                        <th class="p-4 text-center">Margin</th>
                        <th class="p-4 text-center">Stok</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-100 text-sm">
                    @foreach(\App\Models\Product::with('stock')->get() as $prod)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4">
                            <img src="{{ asset('assets/images/products/' . ($prod->gambar ?? 'default.jpg')) }}" 
                                 class="w-10 h-10 object-cover rounded-lg border border-gray-100"
                                 onerror="this.onerror=null;this.src='{{ asset('assets/images/products/default.jpg') }}';">
                        </td>
                        <td class="p-4 font-mono font-semibold text-indigo-600">{{ $prod->kode_barang }}</td>
                        <td class="p-4 font-medium text-gray-900">{{ $prod->nama_barang }}</td>
                        <td class="p-4">Rp {{ number_format($prod->harga_beli, 0, ',', '.') }}</td>
                        <td class="p-4 font-semibold text-emerald-600">Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}</td>
                        <td class="p-4 text-center">
                            <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-2 py-1 rounded-md">
                                +{{ number_format($prod->profit_margin, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="p-4 text-center font-bold text-gray-800">{{ $prod->stock->stok_bagus ?? 0 }} Pcs</td>
                        <td class="p-4 text-center">
                            <button onclick="bukaModalEdit({{ json_encode($prod) }})" class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modal-produk" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm justify-center items-center p-4 hidden flex z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full overflow-hidden">
        <div class="bg-indigo-900 p-4 text-white flex justify-between items-center">
            <h3 class="font-bold"><i class="fa-solid fa-box-open mr-2"></i> Form Produk Baru</h3>
            <button onclick="tutupModal()" class="text-xl">&times;</button>
        </div>
        <form id="form-tambah-produk" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Distributor</label>
                <select id="distributor_id" required class="w-full p-2.5 bg-gray-50 border rounded-lg">
                    @foreach(\App\Models\Distributor::all() as $dist)
                        <option value="{{ $dist->id }}">{{ $dist->nama_distributor }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Kode Barang</label>
                    <input type="text" id="kode_barang" required class="w-full p-2.5 bg-gray-50 border rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Nama Barang</label>
                    <input type="text" id="nama_barang" required class="w-full p-2.5 bg-gray-50 border rounded-lg">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Nama File Gambar (e.g. minyak.jpg)</label>
                <input type="text" id="gambar" required class="w-full p-2.5 bg-gray-50 border rounded-lg">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Harga Beli</label>
                    <input type="number" id="harga_beli" required class="w-full p-2.5 bg-gray-50 border rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Harga Jual</label>
                    <input type="number" id="harga_jual" required class="w-full p-2.5 bg-gray-50 border rounded-lg">
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="tutupModal()" class="px-4 py-2 bg-gray-100 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-edit-produk" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm justify-center items-center p-4 hidden flex z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full overflow-hidden">
        <div class="bg-amber-600 p-4 text-white flex justify-between items-center">
            <h3 class="font-bold"><i class="fa-solid fa-pen-to-square mr-2"></i> Edit Data Gambar & Produk</h3>
            <button onclick="tutupModalEdit()" class="text-xl">&times;</button>
        </div>
        <form id="form-edit-produk" class="p-6 space-y-4">
            <input type="hidden" id="edit_id">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Nama Barang</label>
                <input type="text" id="edit_nama_barang" required class="w-full p-2.5 bg-gray-50 border rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Nama File Gambar Pasangan (Sesuai Folder VS Code)</label>
                <input type="text" id="edit_gambar" placeholder="beras.jpg" required class="w-full p-2.5 bg-amber-50 border border-amber-300 rounded-lg font-bold text-gray-800">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Harga Beli</label>
                    <input type="number" id="edit_harga_beli" required class="w-full p-2.5 bg-gray-50 border rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Harga Jual</label>
                    <input type="number" id="edit_harga_jual" required class="w-full p-2.5 bg-gray-50 border rounded-lg">
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="tutupModalEdit()" class="px-4 py-2 bg-gray-100 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg">Update Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModal() { document.getElementById('modal-produk').classList.remove('hidden'); }
    function tutupModal() { document.getElementById('modal-produk').classList.add('hidden'); document.getElementById('form-tambah-produk').reset(); }
    
    // Variabel global untuk menyimpan data produk asli yang sedang diedit
    let produkAktif = null;

    function bukaModalEdit(prod) {
        produkAktif = prod; // Simpan object produk lengkap agar data relasi/field unik tidak hilang
        
        document.getElementById('edit_id').value = prod.id;
        document.getElementById('edit_nama_barang').value = prod.nama_barang;
        document.getElementById('edit_gambar').value = prod.gambar || '';
        document.getElementById('edit_harga_beli').value = prod.harga_beli;
        document.getElementById('edit_harga_jual').value = prod.harga_jual;
        document.getElementById('modal-edit-produk').classList.remove('hidden');
    }
    function tutupModalEdit() { document.getElementById('modal-edit-produk').classList.add('hidden'); }

    // AJAX TAMBAH
    document.getElementById('form-tambah-produk').addEventListener('submit', async (e) => {
        e.preventDefault();
        const data = {
            distributor_id: document.getElementById('distributor_id').value,
            kode_barang: document.getElementById('kode_barang').value,
            nama_barang: document.getElementById('nama_barang').value,
            gambar: document.getElementById('gambar').value,
            harga_beli: parseFloat(document.getElementById('harga_beli').value),
            harga_jual: parseFloat(document.getElementById('harga_jual').value),
        };
        const res = await fetch('/web-products', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            body: JSON.stringify(data)
        });
        if (res.ok) { alert('Produk berhasil ditambah!'); window.location.reload(); }
    });

    // AJAX UPDATE
    document.getElementById('form-edit-produk').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('edit_id').value;
        
        const data = {
            distributor_id: produkAktif.distributor_id, // Kirim distributor_id asli bawaan database
            kode_barang: produkAktif.kode_barang,       // Kirim kode_barang asli bawaan database
            nama_barang: document.getElementById('edit_nama_barang').value,
            gambar: document.getElementById('edit_gambar').value,
            harga_beli: parseFloat(document.getElementById('edit_harga_beli').value),
            harga_jual: parseFloat(document.getElementById('edit_harga_jual').value),
        };

        try {
            const res = await fetch('/web-products/' + id, {
                method: 'PUT',
                headers: { 
                    'Content-Type': 'application/json', 
                    'Accept': 'application/json', 
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
                },
                body: JSON.stringify(data)
            });

            if (res.ok) { 
                alert('🎉 Gambar Berhasil Disinkronkan!'); 
                window.location.reload(); 
            } else { 
                const errorData = await res.json();
                alert('Gagal update: ' + (errorData.message || 'Periksa kembali input data.')); 
            }
        } catch (error) {
            alert('Terjadi kesalahan koneksi ke server.');
        }
    });
</script>
@endsection