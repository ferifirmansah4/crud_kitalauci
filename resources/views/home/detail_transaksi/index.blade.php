@extends('layouts.master')

@section('content')
<style>
/* === Tema Ungu Elegan === */
body {
    background-color: #f4f2f8;
}

.card {
    background: #ffffff;
    border: none;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(150, 0, 255, 0.1);
    overflow: hidden;
    animation: fadeInUp 1s ease;
}

/* Animasi Muncul Halus */
@keyframes fadeInUp {
    from {
        transform: translateY(40px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Header toko */
.receipt-header {
    background: linear-gradient(135deg, #7b2ff7, #9c5eff);
    color: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    margin-bottom: 20px;
    animation: fadeInDown 1s ease;
}
@keyframes fadeInDown {
    from {
        transform: translateY(-40px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Tombol animasi */
.btn-anim {
    transition: all 0.3s ease;
}
.btn-anim:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(155, 0, 255, 0.3);
}

/* Garis hias */
.dashed-line {
    border-top: 2px dashed #c5a3ff;
    margin: 15px 0;
}

/* Efek hover tabel */
.table-hover tbody tr:hover {
    background-color: #f9f6ff;
    transition: background 0.3s ease;
}

/* Total bayar */
.total-box {
    background: linear-gradient(135deg, #8a2be2, #a463ff);
    color: white;
    padding: 10px 15px;
    border-radius: 10px;
    font-weight: 600;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 10px rgba(140, 0, 255, 0.2);
    animation: fadeIn 1s ease;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Catatan */
.receipt-footer {
    animation: fadeIn 1.2s ease;
    color: #666;
}
</style>

<div class="content-wrapper">
    <div class="content-header text-center">
        <h2 class="m-0 fw-bold text-purple" style="color:#7b2ff7;">🧾 Struk Transaksi</h2>
        <p class="text-muted">Rincian Pembelian Anda</p>
    </div>

    <section class="content">
        <div class="container-fluid d-flex justify-content-center">
            <div class="card p-4" style="max-width: 650px; width: 100%;">
                <div class="receipt-header">
                    <h3 class="fw-bold mb-0">TOKO Kitalauci</h3>
                    <p class="mb-0">Jl. Ciwidey No.123, Bandung</p>
                    <small>Telp: (022) 9876-5432</small>
                </div>

                <div class="receipt-body">
                    <!-- Informasi Transaksi -->
                    @foreach($transaksi as $t)
                        <div class="bg-light p-3 rounded mb-3 shadow-sm">
                            <p class="mb-1"><strong>ID Transaksi:</strong> {{ $t->id }}</p>
                            <p class="mb-1"><strong>Tanggal:</strong> {{ $t->tanggal_transaksi }}</p>
                            <p class="mb-1"><strong>Kasir:</strong> {{ $t->kasir->name ?? '-' }}</p>
                            <p class="mb-0"><strong>Pelanggan:</strong> {{ $t->pelanggan->nama_pelanggan ?? '-' }}</p>
                        </div>
                    @endforeach

                    <hr class="dashed-line">

                    <!-- Tabel Barang -->
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle">
                            <thead class="table-light text-center">
                                <tr style="color:#7b2ff7;">
                                    <th>Barang</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detail_transaksi as $d)
                                    <tr>
                                        <td class="text-start">{{ $d->barang->nama_barang ?? '-' }}</td>
                                        <td class="text-center">{{ $d->jumlah }}</td>
                                        <td class="text-end">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr class="dashed-line">

                    <!-- Total Bayar -->
                    <div class="d-flex justify-content-between align-items-center total-box mt-2">
                        <span>💰 Total Bayar</span>
                        <span>Rp {{ number_format($detail_transaksi->sum('subtotal'), 0, ',', '.') }}</span>
                    </div>

                    <!-- Catatan -->
                    <div class="text-center mt-4 receipt-footer">
                        <p class="fw-semibold text-success mb-1">Terima kasih telah berbelanja 💜</p>
                        <small>Barang yang sudah dibeli tidak dapat dikembalikan.</small>
                    </div>

                    <!-- Tombol -->
                    <div class="text-center mt-4">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm btn-anim me-2">
                            ⬅ Kembali
                        </a>
                        <button class="btn btn-purple btn-sm btn-anim text-white px-3" style="background:#8a2be2;" onclick="window.print()">
                            🖨 Cetak Struk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
