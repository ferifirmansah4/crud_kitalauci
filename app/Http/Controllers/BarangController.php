<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('home.barang.index', compact('barang'));
    }

    public function create()
    {
        return view('home.barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_barang'  => 'required',
            'kategori'     => 'required',
            'harga'        => 'required|numeric',
            'stok'         => 'required|integer',
            'diskon'       => 'required|numeric|min:0|max:100',
        ]);

        // Upload gambar jika ada
        $fileName = null;
        if ($request->hasFile('gambar')) {
            $fileName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('assets/gambar'), $fileName);
        }

        // Hitung harga setelah diskon
        $hargasetelahdiskon = $request->harga - ($request->harga * $request->diskon / 100);

        // Simpan ke database
        Barang::create([
            'gambar'               => $fileName,
            'nama_barang'          => $request->nama_barang,
            'kategori'             => $request->kategori,
            'harga'                => $request->harga,
            'stok'                 => $request->stok,
            'diskon'               => $request->diskon,
            'hargasetelahdiskon'   => $hargasetelahdiskon,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('home.barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_barang'  => 'required',
            'kategori'     => 'required',
            'harga'        => 'required|numeric',
            'stok'         => 'required|integer',
            'diskon'       => 'required|numeric|min:0|max:100',
        ]);

        $barang = Barang::findOrFail($id);

        // Upload gambar baru jika ada
        $fileName = $barang->gambar;
        if ($request->hasFile('gambar')) {
            if ($barang->gambar && file_exists(public_path('assets/gambar/' . $barang->gambar))) {
                unlink(public_path('assets/gambar/' . $barang->gambar));
            }

            $fileName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('assets/gambar'), $fileName);
        }

        // Hitung ulang harga setelah diskon
        $hargasetelahdiskon = $request->harga - ($request->harga * $request->diskon / 100);

        // Update data
        $barang->update([
            'gambar'             => $fileName,
            'nama_barang'        => $request->nama_barang,
            'kategori'           => $request->kategori,
            'harga'              => $request->harga,
            'stok'               => $request->stok,
            'diskon'             => $request->diskon,
            'hargasetelahdiskon' => $hargasetelahdiskon,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->gambar && file_exists(public_path('assets/gambar/' . $barang->gambar))) {
            unlink(public_path('assets/gambar/' . $barang->gambar));
        }

        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
