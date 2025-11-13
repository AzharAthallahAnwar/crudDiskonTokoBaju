<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan penjualan.
     */
    public function index(Request $request)
    {
        // Eager load detail supaya tidak N+1
        $penjualan = Penjualan::with('detailPenjualans')->get();

        $dataLaporan = $penjualan->map(function ($p) {
            // Ambil total dari kolom penjualan jika tersedia (ini yang paling akurat karena diset di store)
            $totalFromPenjualan = isset($p->total) ? (float) $p->total : null;

            // Jumlahkan subtotal di detail (karena kamu menyimpan subtotal di detail.harga)
            $totalFromDetails = (float) $p->detailPenjualans->sum('harga');

            // Pilih sumber total: gunakan kolom penjualan kalau ada, kalau tidak pakai dari detail
            $totalPenjualan = $totalFromPenjualan !== null ? $totalFromPenjualan : $totalFromDetails;

            // total barang = jumlah qty di detail
            $totalBarang = (int) $p->detailPenjualans->sum('jumlah');

            return [
                'tanggal' => $p->tgl,
                'no_bon' => $p->no_bon,
                'total_barang' => $totalBarang,
                'total_penjualan' => $totalPenjualan,
                'pembayaran' => $p->bayar,
                'pendapatan' => $totalPenjualan,
            ];
        });

        $totalPendapatanSemua = $dataLaporan->sum('pendapatan');

        return view('home.laporan', compact('dataLaporan', 'totalPendapatanSemua'));
    }
}
