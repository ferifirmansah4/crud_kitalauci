@extends('layouts.master')
@section('content')

<style>
:root {
    --primary: #b57bff; /* Ungu pastel */
    --secondary: #ff9acb; /* Pink lembut */
    --dark-bg: #f3e5f5;
    --card-bg: rgba(255, 255, 255, 0.35);
    --table-bg: rgba(255, 255, 255, 0.4);
    --shadow: 0 4px 15px rgba(186, 104, 200, 0.3);
    --text-light: #4a004e;
    --text-soft: #6a1b9a;
}

body {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: var(--text-light);
    font-family: 'Poppins', sans-serif;
}

/* === CONTENT WRAPPER === */
.content-wrapper {
    padding: 40px;
}
.page-titles {
    margin-bottom: 25px;
}
.breadcrumb {
    background: transparent;
    color: var(--text-soft);
}
.dashboard-title {
    background: linear-gradient(135deg, #ab47bc, #f06292);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
    text-shadow: 0 2px 6px rgba(255, 192, 203, 0.3);
}

/* === CARD STAT === */
.card-stat {
    border: none;
    border-radius: 16px;
    color: #fff;
    padding: 20px;
    box-shadow: var(--shadow);
    background: linear-gradient(135deg, #ce93d8, #f48fb1);
    transition: 0.3s ease;
}
.card-stat:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(240, 98, 146, 0.5);
}
.card-stat h3 {
    font-size: 28px;
    font-weight: 700;
}
.card-stat p {
    margin-bottom: 0;
    opacity: 0.9;
}

/* === CARD TABEL === */
.card {
    background: var(--card-bg);
    border: none;
    border-radius: 15px;
    box-shadow: var(--shadow);
    color: var(--text-light);
    backdrop-filter: blur(15px);
}

/* === TABEL === */
.table-custom {
    width: 100%;
    border-collapse: collapse;
    background: var(--table-bg);
    border-radius: 12px;
    overflow: hidden;
}
.table-custom thead {
    background: linear-gradient(135deg, #ba68c8, #f48fb1);
    color: #fff;
}
.table-custom th, .table-custom td {
    padding: 12px;
    text-align: center;
    border: none;
}
.table-custom tbody td {
    color: #4a004e;
}
.table-custom tbody tr:hover {
    background: rgba(255,255,255,0.6);
}
.table-custom tbody td[colspan="6"] {
    color: rgba(74, 0, 78, 0.6);
    padding: 25px 0;
}

/* === BADGE === */
.badge {
    background: linear-gradient(135deg, var(--secondary), var(--primary));
    border-radius: 10px;
    padding: 6px 10px;
    color: white;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(240, 98, 146, 0.4);
}

/* === RESPONSIVE === */
@media (max-width: 768px) {
    .content-wrapper {
        padding: 20px;
    }
    .dashboard-title {
        font-size: 20px;
    }
}

</style>

<div class="content-wrapper">

    <!-- Header -->
    <div class="row page-titles">
        <div class="col-md-6 col-12">
            <h2 class="dashboard-title"> Dashboard</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row text-center mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card-stat">
                <h3>{{ $totalPelanggan ?? 0 }}</h3>
                <p>Total Pelanggan</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card-stat">
                <h3>{{ $totalBarang ?? 0 }}</h3>
                <p>Total Barang</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card-stat">
                <h3>{{ $totalTransaksi ?? 0 }}</h3>
                <p>Total Transaksi</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card-stat">
                <h3>{{ $totalUser ?? 0 }}</h3>
                <p>Total Kasir</p>
            </div>
        </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="row">
        <div class="col-12">
            <div class="card p-4">
                <h4 class="fw-bold mb-3"><i class="ti-receipt"></i> Transaksi Terbaru</h4>
                <p style="color: #f8bbd0;">Daftar transaksi terakhir yang dilakukan pelanggan</p>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Total Harga</th>
                                <th>Metode Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksiTerbaru as $index => $t)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('d M Y') }}</td>
                                    <td>{{ $t->pelanggan->nama_pelanggan ?? 'Tidak ada' }}</td>
                                    <td>{{ $t->kasir->name ?? 'Tidak ada' }}</td>
                                    <td><strong>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</strong></td>
                                    <td><span class="badge">{{ $t->metode_pembayaran }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">Belum ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

