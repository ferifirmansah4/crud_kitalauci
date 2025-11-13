<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'id_kasir',
        'id_pelanggan',
        'tanggal_transaksi',
        'total_harga',
        'metode_pembayaran'
    ];

    // Relasi ke Kasir (setiap transaksi dilakukan oleh satu kasir)
    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_kasir','id');
    }

    // Relasi ke Pelanggan (setiap transaksi milik satu pelanggan)
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan','id');
    }

    // Relasi ke DetailTransaksi (1 transaksi bisa punya banyak item)
    public function detailTransaksi()
    {
        return $this->hasMany(Detail_Transaksi::class, 'id_transaksi','id');
    }

    public function getTotalHargaSetelahDiskonAttribute()
    {
        return $this->detailTransaksi->sum(function ($detail) {
            // Menghitung harga setelah diskon untuk setiap barang
            return $detail->barang->hargasetelahdiskon * $detail->jumlah;
        });
    }
}
