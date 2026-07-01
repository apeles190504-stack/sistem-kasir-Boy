@extends('layouts.app')

@section('title', 'Laporan Keuangan & Buku Kas')

@section('content')
<div class="space-y-6">
    
    <div class="bg-gradient-to-r from-indigo-900 to-indigo-800 p-6 rounded-2xl shadow-md text-white flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-sm text-indigo-200 font-medium uppercase tracking-wider block">Total Saldo Kas Toko Saat Ini</span>
            <span class="text-3xl font-black mt-1 block">
                Rp {{ number_format((\App\Models\CashLedger::orderBy('id', 'desc')->first()->saldo_akhir ?? 0), 0, ',', '.') }}
            </span>
        </div>
        <div class="bg-indigo-700/50 p-4 rounded-xl text-3xl hidden sm:block">
            <i class="fa-solid fa-vault text-amber-400"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-book text-indigo-600"></i> Jurnal Arus Kas (Uang Masuk & Keluar)
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 font-semibold text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Keterangan / Log</th>
                        <th class="p-4 text-center">Tipe Kas</th>
                        <th class="p-4 text-right">Nominal Transaksi</th>
                        <th class="p-4 text-right">Saldo Akhir</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-100 text-sm">
                    @forelse(\App\Models\CashLedger::orderBy('id', 'desc')->get() as $ledger)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 font-medium">{{ $ledger->tanggal }}</td>
                        <td class="p-4 text-gray-600 font-semibold">{{ $ledger->keterangan }}</td>
                        <td class="p-4 text-center">
                            @if($ledger->tipe === 'in')
                                <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full">
                                    <i class="fa-solid fa-arrow-down-long mr-1"></i> Masuk (POS)
                                </span>
                            @else
                                <span class="bg-rose-100 text-rose-800 text-xs font-bold px-3 py-1 rounded-full">
                                    <i class="fa-solid fa-arrow-up-long mr-1"></i> Keluar (Restock)
                                </span>
                            @endif
                        </td>
                        <td class="p-4 text-right font-bold {{ $ledger->tipe === 'in' ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $ledger->tipe === 'in' ? '+' : '-' }} Rp {{ number_format($ledger->nominal, 0, ',', '.') }}
                        </td>
                        <td class="p-4 text-right font-mono font-bold text-gray-800">
                            Rp {{ number_format($ledger->saldo_akhir, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400 italic">Belum ada riwayat arus keuangan kas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection