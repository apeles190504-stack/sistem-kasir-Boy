@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Selamat Datang Kembali, Admin!</h2>
            <p class="text-gray-500 mt-1">Berikut adalah ringkasan performa toko dan sistem manajemen kasir hari ini.</p>
        </div>
        <div class="text-4xl hidden sm:block">🚀</div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-5">
            <div class="p-4 bg-blue-50 text-blue-600 rounded-xl text-2xl"><i class="fa-solid fa-box"></i></div>
            <div>
                <span class="text-sm text-gray-400 font-medium block">Total Produk</span>
                <span class="text-2xl font-bold text-gray-800">{{ \App\Models\Product::count() }}</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-5">
            <div class="p-4 bg-emerald-50 text-emerald-600 rounded-xl text-2xl"><i class="fa-solid fa-warehouse"></i></div>
            <div>
                <span class="text-sm text-gray-400 font-medium block">Stok Ready</span>
                <span class="text-2xl font-bold text-gray-800">{{ \App\Models\Stock::sum('stok_bagus') }} Pcs</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-5">
            <div class="p-4 bg-rose-50 text-rose-600 rounded-xl text-2xl"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div>
                <span class="text-sm text-gray-400 font-medium block">Total Hutang</span>
                <span class="text-2xl font-bold text-gray-800">Rp {{ number_format(\App\Models\Debt::sum('sisa_hutang'), 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-5">
            <div class="p-4 bg-amber-50 text-amber-600 rounded-xl text-2xl"><i class="fa-solid fa-vault"></i></div>
            <div>
                <span class="text-sm text-gray-400 font-medium block">Saldo Kas</span>
                <span class="text-2xl font-bold text-gray-800">Rp {{ number_format((\App\Models\CashLedger::orderBy('id', 'desc')->first()->saldo_akhir ?? 0), 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-list text-indigo-600"></i> Produk yang Tersedia (Data Master Seeder)
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 font-semibold text-sm border-b border-gray-100">
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4">Harga Beli</th>
                        <th class="p-4">Harga Jual</th>
                        <th class="p-4">Profit Margin</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-100 text-sm">
                    @foreach(\App\Models\Product::all() as $prod)
                    <tr>
                        <td class="p-4 font-mono font-semibold text-indigo-600">{{ $prod->kode_barang }}</td>
                        <td class="p-4 font-medium">{{ $prod->nama_barang }}</td>
                        <td class="p-4">Rp {{ number_format($prod->harga_beli, 0, ',', '.') }}</td>
                        <td class="p-4">Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}</td>
                        <td class="p-4 text-emerald-600 font-semibold">Rp {{ number_format($prod->profit_margin, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection