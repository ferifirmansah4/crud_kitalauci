<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Detail_transaksi;
use App\Models\Transaksi;

class Detail_transaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksi = Transaksi::with(['kasir', 'pelanggan'])->get();
        $detail_transaksi = Detail_transaksi::all();
        return view('home.detail_transaksi.index', compact('detail_transaksi', 'transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.detail_transaksi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'id_transaksi' => 'required|max:45',
            'id_barang' => 'required',
            'jumlah' => 'required|numeric',
            'harga_satuan' => 'required',
            'subtotal' => 'required',
        ]);

        // Simpan data
        Detail_transaksi::create([
            'id_transaksi' => $request->id_transaksi,
            'id_barang' => $request->id_barang,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan,
            'subtotal' => $request->subtotal,
        ]);

        // Redirect setelah berhasil simpan
        return redirect()->route('detail_transaksi.index')->with('success', 'Data detail_transaksi berhasil ditambahkan!');
    }

    /**
     * Show the specified resource.
     * PERBAIKAN: Method show sekarang mengambil transaksi beserta detail dan barangnya.
     */
    public function show($id)
    {
        // Perbaiki relasi dan ambil data detail transaksi yang lengkap dengan barangnya
        $transaksi = Transaksi::with(['kasir', 'pelanggan', 'detailTransaksi.barang'])->findOrFail($id);

        // Ambil detail transaksi dari transaksi tersebut
        $detail_transaksi = $transaksi->detailTransaksi;

        // Kirim ke view detail_transaksi.show (pastikan view ini ada)
        return view('home.detail_transaksi.show', compact('transaksi', 'detail_transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $detail_transaksi = Detail_transaksi::find($id);
        return view('home.detail_transaksi.edit', compact('detail_transaksi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // melakukan validasi data
        $request->validate([
            'id_transaksi' => 'required|max:45',
            'id_barang' => 'required',
            'jumlah' => 'required|numeric',
            'harga_satuan' => 'required',
            'subtotal' => 'required',
        ]);

        // update data detail_transaksi
        $detail_transaksi = Detail_transaksi::find($id);
        $detail_transaksi->update([
            'id_transaksi' => $request->id_transaksi,
            'id_barang' => $request->id_barang,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan,
            'subtotal' => $request->subtotal,
        ]);

        return redirect()->route('detail_transaksi.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $detail_transaksi = Detail_transaksi::find($id);
        $detail_transaksi->delete();
        return redirect()->route('detail_transaksi.index');
    }
}
