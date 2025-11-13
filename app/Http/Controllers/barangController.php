<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class barangController extends Controller
{

    private function generateKodeBarang()
    {
        //cari data yg paling besar soalnya di balik 
        $kdTerakhir = Barang::orderBy('kd_barang', 'desc')->first();

        //kalo data gk ada bakal bikin buat data pertamanya
        if(!$kdTerakhir){
            return 'BRG001';
        }

        //ambil data belakangnya 
        //caranya ngiris si stringnya jadi index trus ambil index yg mulai dari 3
        $noBelakang = (int) substr($kdTerakhir->kd_barang, 3);
        $noSelanjutnya = $noBelakang + 1;

        //balikin nilai pake brg lagi 
        return 'BRG' . str_pad($noSelanjutnya, 3, 0, STR_PAD_LEFT);


    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();
        return view('home.barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|max:100',
            'harga_barang' => 'required|max:12,2',
            'satuan' => 'required:max:100', 
            'stok' => 'required|max:12', 
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2084'
        ]);

        //panggil funsi pripave generate kdbarang
        $kd_barang = $this->generateKodeBarang();

        //proses penyimpana gambar
        $path = null;
        if($request->hasFile('photo')){
            $path =$request->file('photo')->store('barang', 'public');
        }

        Barang::create([
            'kd_barang' => $kd_barang,
            'nama_barang' => $request->nama_barang,
            'harga_barang' => $request->harga_barang, 
            'satuan' => $request->satuan,
            'stok' => $request->stok, 
            'photo' => $path

        ]);

        return redirect()->route('barang.index')->with('success', 'data berhasil di tambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = Barang::find($id);
        return view('home.barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barang = Barang::find($id);
                $request->validate([
            'nama_barang' => 'required|max:100',
            'harga_barang' => 'required|max:12,2',
            'satuan' => 'required:max:100', 
            'stok' => 'required|max:12', 
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2084'
        ]);

        //pengecekan gambar
        if($request->hasfile('photo')){
            if($barang->photo && Storage::disk('public')->exists($barang->photo));
                Storage::disk('public')->delete($barang->photo);
            
            $pathPhoto = $request->file('photo')->store('barang', 'public');
        }else{
             $pathPhoto = $barang->photo;
        }

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'harga_barang' => $request->harga_barang, 
            'satuan' => $request->satuan,
            'stok' => $request->stok, 
            'photo' => $pathPhoto
        ]);

        return redirect()->route('barang.index')->with('success', 'data berhasil diubah');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::find($id);

        //cek photo
        if($barang->photo && Storage::disk('public')->exists($barang->photo)){
            Storage::disk('public')->delete($barang->photo);
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'data berhasil dihapus');
    }
}
