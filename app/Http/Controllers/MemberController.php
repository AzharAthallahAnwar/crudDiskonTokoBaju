<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $member = Member::all();
        return view("home.member.index", compact('member'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.member.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi
        $request->validate([
            'nama' => 'required|max:100',
            'no_tlp' => 'required|max:16',
            'tgl_daftar' => 'required|date',
            
        ]);

        Member::create([
            'nama' => $request->nama,
            'no_tlp' => $request->no_tlp,
            'tgl_daftar' => $request->tgl_daftar
        ]);

        return redirect()->route('member.index')->with('success', 'data berhasil ditambah');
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
        $member = Member::find($id);
       return view('home.member.edit',compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //validasi
        $request->validate([
            'nama' => 'required|max:100',
            'no_tlp' => 'required|max:16',
            'tgl_daftar' => 'required|date',
            'status' => 'required|in:aktif,tidak'
            
        ]);

        $member = Member::find($id);
        $member->update([
            'nama' => $request->nama,
            'no_tlp' => $request->no_tlp,
            'tgl_daftar' => $request->tgl_daftar,
            'status' => $request->status
        ]);
        
        return redirect()->route('member.index')->with('success', 'data berhasil di ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $member = Member::find($id);
        $member->delete();
        return redirect()->route('member.index')->with('success', 'data berhasil dihapus');
    }
}
