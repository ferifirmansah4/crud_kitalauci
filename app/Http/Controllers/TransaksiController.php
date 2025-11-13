<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Barang;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksi = Transaksi::with(['kasir', 'pelanggan'])->get();

        return view('home.transaksi.index', compact('transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kasir = User::all();
        $pelanggan = Pelanggan::all();
        $barang = Barang::all(); // Tambahkan agar bisa pilih barang di form

        return view('home.transaksi.create', compact('kasir','pelanggan','barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'id_kasir' => 'required|exists:users,id',
            'id_pelanggan' => 'required',
            'tanggal_transaksi' => 'required|date',
            'id_barang' => 'required|exists:barangs,id', // tambahkan validasi barang
            'metode_pembayaran' => 'required',
        ]);

        // Ambil data barang yang dipilih
        $barang = Barang::findOrFail($request->id_barang);

        // Ambil harga setelah diskon
        $hargaSetelahDiskon = $barang->hargasetelahdiskon;

        // Simpan data transaksi
        Transaksi::create([
            'id_kasir' => $request->id_kasir,
            'id_pelanggan' => $request->id_pelanggan,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'total_harga' => $hargaSetelahDiskon, // otomatis dari tabel barangs
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        // Redirect setelah berhasil simpan
        return redirect()->route('transaksi.index')->with('success', 'Data transaksi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $transaksi = Transaksi::with(['user', 'pelanggan'])->findOrFail($id);
        $detail_transaksi = \App\Models\Detail_Transaksi::with('barang')
            ->where('id_transaksi', $id)
            ->get();

        return view('home.detail_transaksi', compact('transaksi', 'detail_transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transaksi = Transaksi::find($id);
        $kasir = User::all();
        $pelanggan = Pelanggan::all();
        $barang = Barang::all(); // agar bisa pilih barang saat edit

        return view('home.transaksi.edit', compact('transaksi','kasir','pelanggan','barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi input
        $request->validate([
            'id_kasir' => 'required|exists:users,id',
            'id_pelanggan' => 'required',
            'tanggal_transaksi' => 'required|date',
            'id_barang' => 'required|exists:barangs,id', // validasi barang
            'metode_pembayaran' => 'required',
        ]);

        // Ambil data barang
        $barang = Barang::findOrFail($request->id_barang);
        $hargaSetelahDiskon = $barang->hargasetelahdiskon;

        // Update data transaksi
        $transaksi = Transaksi::find($id);
        $transaksi->update([
            'id_kasir' => $request->id_kasir,
            'id_pelanggan' => $request->id_pelanggan,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'total_harga' => $hargaSetelahDiskon, // otomatis update harga
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        return redirect()->route('transaksi.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = Transaksi::find($id);
        $transaksi->delete();
        return redirect()->route('transaksi.index');
    }
}
