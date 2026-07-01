<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\DebtPayment;
use App\Models\Receivable;
use App\Models\ReceivablePayment;
use App\Models\CashLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    // ==================== ALUR HUTANG (TOKO KE DISTRIBUTOR) ====================

    // 1. Tampilkan semua daftar hutang toko
    public function debtIndex()
    {
        $debts = Debt::with(['purchase.distributor', 'payments'])->get();
        return response()->json(['status' => 'success', 'data' => $debts], 200);
    }

    // 2. Catat Cicilan/Pelunasan Hutang Toko (Otomatis Kurangi Hutang & Catat Uang Keluar di Kas)
    public function payDebt(Request $request, $id)
    {
        $request->validate([
            'tanggal_bayar'     => 'required|date',
            'jumlah_bayar'      => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|string',
            'nota_bukti'        => 'nullable|string',
        ]);

        $debt = Debt::find($id);
        if (!$debt) {
            return response()->json(['status' => 'error', 'message' => 'Data hutang tidak ditemukan'], 404);
        }

        if ($debt->status === 'paid') {
            return response()->json(['status' => 'error', 'message' => 'Hutang ini sudah lunas!'], 400);
        }

        DB::beginTransaction();
        try {
            // A. Simpan data pembayaran ke debt_payments
            DebtPayment::create([
                'debt_id'           => $debt->id,
                'tanggal_bayar'     => $request->tanggal_bayar,
                'jumlah_bayar'      => $request->jumlah_bayar,
                'metode_pembayaran' => $request->metode_pembayaran,
                'nota_bukti'        => $request->nota_bukti,
            ]);

            // B. Update sisa hutang di tabel debts
            $debt->sisa_hutang -= $request->jumlah_bayar;
            
            if ($debt->sisa_hutang <= 0) {
                $debt->sisa_hutang = 0;
                $debt->status = 'paid';
            } else {
                $debt->status = 'partial';
            }
            $debt->save();

            // OTOMATISASI 1: Catat uang keluar di Buku Kas (Cash Ledger)
            $lastLedger = CashLedger::orderBy('id', 'desc')->first();
            $currentSaldo = $lastLedger ? $lastLedger->saldo_akhir : 0;

            CashLedger::create([
                'tanggal'     => $request->tanggal_bayar,
                'tipe'        => 'out', // Uang Keluar
                'nominal'     => $request->jumlah_bayar,
                'keterangan'  => "Bayar Hutang ke Distributor untuk Nota: " . ($debt->purchase->no_nota ?? 'N/A'),
                'saldo_akhir' => $currentSaldo - $request->jumlah_bayar, // Saldo berkurang
            ]);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Pembayaran hutang berhasil dicatat! Kas berkurang.'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Gagal bayar hutang: ' . $e->getMessage()], 500);
        }
    }


    // ==================== ALUR PIUTANG (PELANGGAN NGUTANG) ====================

    // 3. Tampilkan semua daftar piutang pelanggan
    public function receivableIndex()
    {
        $receivables = Receivable::with(['sale', 'payments'])->get();
        return response()->json(['status' => 'success', 'data' => $receivables], 200);
    }

    // 4. Terima Cicilan/Pelunasan Piutang Pelanggan (Otomatis Kurangi Piutang & Catat Uang Masuk di Kas)
    public function receivePayment(Request $request, $id)
    {
        $request->validate([
            'tanggal_bayar'     => 'required|date',
            'jumlah_bayar'      => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|string',
            'nota_bukti'        => 'nullable|string',
        ]);

        $receivable = Receivable::find($id);
        if (!$receivable) {
            return response()->json(['status' => 'error', 'message' => 'Data piutang tidak ditemukan'], 404);
        }

        if ($receivable->status === 'paid') {
            return response()->json(['status' => 'error', 'message' => 'Piutang pelanggan ini sudah lunas!'], 400);
        }

        DB::beginTransaction();
        try {
            // A. Simpan data cicilan ke receivable_payments
            ReceivablePayment::create([
                'receivable_id'     => $receivable->id,
                'tanggal_bayar'     => $request->tanggal_bayar,
                'jumlah_bayar'      => $request->jumlah_bayar,
                'metode_pembayaran' => $request->metode_pembayaran,
                'nota_bukti'        => $request->nota_bukti,
            ]);

            // B. Update sisa piutang di tabel receivables
            $receivable->sisa_piutang -= $request->jumlah_bayar;

            if ($receivable->sisa_piutang <= 0) {
                $receivable->sisa_piutang = 0;
                $receivable->status = 'paid';
            } else {
                $receivable->status = 'partial';
            }
            $receivable->save();

            // OTOMATISASI 2: Catat uang masuk di Buku Kas (Cash Ledger)
            $lastLedger = CashLedger::orderBy('id', 'desc')->first();
            $currentSaldo = $lastLedger ? $lastLedger->saldo_akhir : 0;

            CashLedger::create([
                'tanggal'     => $request->tanggal_bayar,
                'tipe'        => 'in', // Uang Masuk
                'nominal'     => $request->jumlah_bayar,
                'keterangan'  => "Terima Cicilan Piutang Pelanggan dari Faktur: " . ($receivable->sale->no_faktur ?? 'N/A'),
                'saldo_akhir' => $currentSaldo + $request->jumlah_bayar, // Saldo bertambah
            ]);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Cicilan piutang berhasil diterima! Kas bertambah.'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Gagal menerima cicilan: ' . $e->getMessage()], 500);
        }
    }


    // ==================== BUKU KAS UTAMA ====================

    // 5. Tampilkan histori seluruh laporan Buku Kas (Arus Kas)
    public function cashLedgerIndex()
    {
        $ledgers = CashLedger::orderBy('id', 'desc')->get();
        return response()->json(['status' => 'success', 'data' => $ledgers], 200);
    }
}