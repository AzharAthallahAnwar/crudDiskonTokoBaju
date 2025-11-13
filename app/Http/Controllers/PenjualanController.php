<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Member;
use App\Models\Penjualan;
use App\Models\User;
use App\Models\Detail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with(['user', 'member'])->get();
        return view('home.penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $member = Member::where('status', 'aktif')->orWhere('nama', 'no_name')->get();
        $user = User::all();
        $barang = Barang::all();
        return view('home.penjualan.create', compact('user', 'member', 'barang'));
    }

    private function generateBon()
    {
        // gunakan class Penjualan (konsisten)
        $last = Penjualan::orderBy('no_bon', 'desc')->first();

        if(!$last) {
            return 'BON001';
        }

        $lastNumber = (int) substr($last->no_bon, 3);
        $nextNumber = $lastNumber + 1;

        return 'BON' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    private function generateKdDetail()
    {
        $last = Detail::orderBy('kd_detail', 'desc')->first();

        if(!$last) {
            return 'DET001';
        }

        $lastNumber = (int) substr($last->kd_detail, 3);
        $nextNumber = $lastNumber + 1;

        return 'DET' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

public function store(Request $request)
{
    $request->validate([
        'id_kasir' => 'required|exists:users,id_kasir',
        'tgl' => 'required|date',
        'bayar' => 'required|numeric|min:0',
        'items_json' => 'required|json',
        'diskon' => 'nullable|numeric|min:0|max:100',
    ]);

    $items = json_decode($request->items_json, true);
    if (!is_array($items)) {
        return redirect()->route('penjualan.create')->withInput()->with('error', 'Items invalid.');
    }

    // cek stok semua item dulu (server-side)
    foreach ($items as $it) {
        $kd = $it['kd'] ?? null;
        $qty = isset($it['qty']) ? (int)$it['qty'] : 0;

        $barang = Barang::where('kd_barang', $kd)->first();
        if (!$barang) {
            return redirect()->route('penjualan.create')->withInput()->with('error', "Barang dengan kode {$kd} tidak ditemukan!");
        }
        if ($barang->stok < $qty) {
            return redirect()->route('penjualan.create')->withInput()->with('error', "Stok barang {$barang->nama_barang} tidak cukup! Sisa stok: {$barang->stok}");
        }
    }

    DB::beginTransaction();
    try {
        // hitung total (harga * qty)
        $total = 0;
        foreach ($items as $it) {
            $price = isset($it['price']) ? (float)$it['price'] : 0;
            $qty = isset($it['qty']) ? (int)$it['qty'] : 0;
            $total += $price * $qty;
        }

        // ambil diskon input (persen) dan clamp 0..100
        $userDiskonPct = (float) $request->input('diskon', 0);
        if ($userDiskonPct < 0) $userDiskonPct = 0;
        if ($userDiskonPct > 100) $userDiskonPct = 100;

        // tentukan effective percent:
        // - jika member dan userDiskon < 95 -> tambahkan 5%
        // - jika userDiskon >=95 -> jangan tambahkan 5% (agar total <=100)
        $effectivePct = $userDiskonPct;
        if ($request->filled('id_member')) {
            $member = Member::find($request->id_member);
            if ($member && $member->member && strtolower($member->member) === 'yes') {
                if ($userDiskonPct < 95) {
                    $effectivePct = min(100, $userDiskonPct + 5);
                } else {
                    $effectivePct = $userDiskonPct;
                }
            }
        }

        // --- NEW: larang diskon 100% ---
        if ($effectivePct >= 100) {
            DB::rollBack();
            return redirect()->route('penjualan.create')
                ->withInput()
                ->with('error', 'Diskon tidak boleh 100%. Masukkan nilai diskon yang lebih kecil.');
        }
        // ---------------------------------

        // hitung diskon nominal dan total akhir
        $diskonNominal = (int) round($total * ($effectivePct / 100));
        $totalAkhir = $total - $diskonNominal;

        // validasi bayar
        if ($request->bayar < $totalAkhir) {
            DB::rollBack();
            return redirect()->route('penjualan.create')->withInput()->with('error', 'Pembayaran kurang. Masukkan nominal yang sesuai.');
        }

        // generate bon
        $nobon = $this->generateBon();

        // simpan penjualan
        $penjualan = Penjualan::create([
            'no_bon' => $nobon,
            'id_kasir' => $request->id_kasir,
            'id_member' => $request->id_member ?: null,
            'tgl' => $request->tgl,
            'diskon' => $effectivePct,
            'total' => $totalAkhir,
            'bayar' => $request->bayar,
            'kembalian' => $request->bayar - $totalAkhir,
        ]);

        // simpan detail + update stok
        foreach ($items as $it) {
            $kd = $it['kd'] ?? null;
            $price = isset($it['price']) ? (float)$it['price'] : 0;
            $qty = isset($it['qty']) ? (int)$it['qty'] : 0;

            $kdDetail = $this->generateKdDetail();

            Detail::create([
                'kd_detail' => $kdDetail,
                'no_bon' => $penjualan->no_bon,
                'kd_barang' => $kd,
                'harga' => $price * $qty,
                'jumlah' => $qty,
            ]);

            if ($kd) {
                Barang::where('kd_barang', $kd)->decrement('stok', $qty);
            }
        }

        DB::commit();
        return redirect()->route('penjualan.index')->with('success', 'Transaksi berhasil disimpan');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Penjualan store error: '.$e->getMessage(), ['trace'=>$e->getTraceAsString()]);
        return redirect()->route('penjualan.create')->withInput()->with('error', 'Terjadi kesalahan: '.$e->getMessage());
    }
}


    public function cetakStruk($no_bon)
    {
        $penjualan = Penjualan::with(['user', 'member', 'detailPenjualans.barang'])->where('no_bon', $no_bon)->firstOrFail();
        $pdf = PDF::loadView('home.penjualan.struk', compact('penjualan'))->setPaper([0, 0, 226.77, 600], 'portrait');
        return $pdf->stream('Struk-' . $penjualan->no_bon . '.pdf');
    }

    // destroy dll tetap seperti semula...
    public function destroy(string $id)
    {
        $penjualan = Penjualan::with('detailPenjualans.barang')->findOrFail($id);

        foreach ($penjualan->detailPenjualans as $detail) {
            if ($detail->barang) {
                $detail->barang->increment('stok', $detail->jumlah);
            }
        }

        $penjualan->detailPenjualans()->delete();
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus!');
    }
}
