<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::all();
        return view("home.user.index",compact("user"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi data
        $request->validate([
            'nama_kasir'=> 'required|max:100',
            'no_tlp'=>'required|max:16',
            'username' => 'required|max:100',
            'password' =>'required|max:100'
        ]);

        //nambah datanya
        User::create([
            'nama_kasir'=> $request->nama_kasir,
            'no_tlp' => $request->no_tlp,
            'username'=> $request->username,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('user.index')->with('success', 'data kasir berhasil ditambah');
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
        $user = User::find($id);
        return view('home.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
                //validasi data
        $request->validate([
            'nama_kasir'=> 'required|max:100',
            'no_tlp'=>'required|max:16',
        ]);

        $user =User::find($id);
        $user->update([
            'nama_kasir'=>$request->nama_kasir,
            'no_tlp'=>$request->no_tlp
        ]);



        return redirect()->route('user.index')->with('success', 'data kasir berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        $user->delete();                                                                                                                
        return redirect()->route('user.index')->with('success', 'data berhasil dihapus');
    }
}
