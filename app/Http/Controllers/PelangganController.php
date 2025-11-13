<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return view('home.pelanggan.index', compact('pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('home.pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */

public function store(Request $request)
{
    // Validasi
    $request->validate([
        'nama_pelanggan' => 'required|max:45',
        'no_hp' => 'required',
        'alamat' => 'required',
    ]);

    // Simpan data
    Pelanggan::create([
        'nama_pelanggan' => $request->nama_pelanggan,
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat,
    ]);

    // Redirect setelah berhasil simpan
    return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil ditambahkan!');
}

    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pelanggan = Pelanggan::find($id);
        return view('home.pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    // melakukan validasi data
$request->validate(
    [
        'nama_pelanggan' => 'required|max:45',
        'no_hp' => 'required',
        'alamat' => 'required',


    ]
);

// update data pelanggan
$pelanggan = pelanggan::find($id);
$pelanggan->update([
    'nama_pelanggan' => $request->nama_pelanggan,
    'no_hp' => $request->no_hp,
    'alamat' => $request->alamat,


]);

return redirect()->route('pelanggan.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $pelanggan=Pelanggan::find($id);
        $pelanggan->delete();
        return redirect()->route('pelanggan.index');

    }
}
