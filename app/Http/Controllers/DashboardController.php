<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Detail;
use App\Models\Member;
use App\Models\User;
use App\Models\Barang;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // total pendapatan (kolom total pada table penjualan)
        $totalPendapatan = (float) Penjualan::sum('total');

        // total jumlah barang terjual (sum jumlah dari detail)
        $totalBarang = (int) Detail::sum('jumlah');

        // total member & total kasir
        $totalMember = (int) Member::count() - 1;
        $totalKasir = (int) User::count();

        // penjualan terbaru (5)
        $penjualanTerbaru = Penjualan::with(['user','member'])->orderBy('tgl','desc')->take(5)->get();

        // Data chart: contoh 7 hari terakhir (labels + values)
        $labels = [];
        $values = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $labels[] = $date;
            $values[] = (float) Penjualan::whereDate('tgl', $date)->sum('total');
        }

        // Data ringkasan lain (opsional) - top produk (by jumlah)
        $topProduk = Detail::select('kd_barang')
            ->selectRaw('SUM(jumlah) as total_jml, SUM(harga) as total_harga')
            ->groupBy('kd_barang')
            ->orderByDesc('total_jml')
            ->take(5)
            ->get();

        return view('home.dashboard', compact(
            'totalPendapatan',
            'totalBarang',
            'totalMember',
            'totalKasir',
            'penjualanTerbaru',
            'labels',
            'values',
            'topProduk'
        ));
    }
}
