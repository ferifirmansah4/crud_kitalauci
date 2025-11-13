@extends('layouts.master')
@section('content')

<div class="content-wrapper" style="background: linear-gradient(135deg, #8e2de2, #4a00e0); min-height: 100vh;">

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h2 class="text-white">Tambah Data transaksi</h2>
        </div>
    </section>

    <!-- Main -->
    <section class="content">
        <div class="container-fluid">
            <div class="card"
                 style="background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(12px); color:#fff;">
                <div class="card-body">
                    <form action="{{ route('transaksi.store') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <!-- Nama kasir -->
                        <div class="mb-3">
                            <label class="form-label">Nama kasir</label>
                            <select class="form-control" name="id_kasir" id="id_kasir"
                                    style="background: rgba(255,255,255,0.2); color:purple; border-radius: 10px;">
                                <option value="">Pilih Kasir</option>
                                @foreach($kasir as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                            @error('id_kasir')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nama Pelanggan -->
                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <select class="form-control" name="id_pelanggan" id="id_pelanggan"
                                    style="background: rgba(255,255,255,0.2); color:purple; border-radius: 10px;">
                                <option value="">Pilih Pelanggan</option>
                                @foreach($pelanggan as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama_pelanggan }}</option>
                                @endforeach
                            </select>
                            @error('id_pelanggan')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pilih Barang -->
                        <div class="mb-3">
                            <label class="form-label">Pilih Barang</label>
                            <select class="form-control" name="id_barang" id="id_barang"
                                    style="background: rgba(255,255,255,0.2); color:purple; border-radius: 10px;">
                                <option value="">Pilih Barang</option>
                                @foreach($barang as $b)
                                    <option value="{{ $b->id }}" data-harga="{{ $b->hargasetelahdiskon }}">
                                        {{ $b->nama_barang }} - Rp {{ number_format($b->hargasetelahdiskon) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_barang')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- tanggal_transaksi -->
                        <div class="mb-3">
                            <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi</label>
                            <input type="date" class="form-control" name="tanggal_transaksi" id="tanggal_transaksi"
                                   value="{{ old('tanggal_transaksi') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius:10px;">
                            @error('tanggal_transaksi')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- total_harga -->
                        <div class="mb-3">
                            <label for="total_harga" class="form-label">Total Harga</label>
                            <input type="number" class="form-control" name="total_harga" id="total_harga"
                                   value="{{ old('total_harga') }}" readonly
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius:10px;">
                            @error('total_harga')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- metode_pembayaran -->
                        <div class="mb-3">
                            <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                            <input type="text" class="form-control" name="metode_pembayaran" id="metode_pembayaran"
                                   value="{{ old('metode_pembayaran') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius:10px;">
                            @error('metode_pembayaran')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tombol -->
                        <button type="submit" class="btn btn-warning" style="border-radius:10px;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-danger" style="border-radius:10px;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Script untuk auto update total_harga -->
<script>
    document.getElementById('id_barang').addEventListener('change', function () {
        let selectedOption = this.options[this.selectedIndex];
        let harga = selectedOption.getAttribute('data-harga') || 0;
        document.getElementById('total_harga').value = harga;
    });
</script>

@endsection
