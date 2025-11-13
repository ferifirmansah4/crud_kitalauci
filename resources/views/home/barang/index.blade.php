@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                    <h1>
                        <a class="btn btn-primary" href="{{ route('barang.create') }}">
                            <i class="fas fa-plus"></i> Tambah Barang
                        </a>
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard v1</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main Content -->
    <section class="content">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-header">
                        <h3>Tabel Barang</h3>
                    </div>
                    <div class="card-body">

                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Gambar</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Diskon (%)</th>
                                    <th>Harga Setelah Diskon</th>
                                    <th>Stok</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barang as $o)
                                    @php
                                        $hargasetelahdiskon = $o->harga - ($o->harga * $o->diskon / 100);
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        {{-- Kolom Gambar --}}
                                        <td>
                                            @if ($o->gambar && file_exists(public_path('assets/gambar/' . $o->gambar)))
                                                <img src="{{ asset('assets/gambar/' . $o->gambar) }}"
                                                     alt="{{ $o->nama_barang }}"
                                                     width="80">
                                            @else
                                                <img src="{{ asset('assets/gambar/nopoto.jpg') }}"
                                                     alt="No Image"
                                                     width="80">
                                            @endif
                                        </td>

                                        <td>{{ $o->nama_barang }}</td>
                                        <td>{{ $o->kategori }}</td>
                                        <td>Rp {{ number_format($o->harga, 0, ',', '.') }}</td>
                                        <td>{{ $o->diskon }}%</td>
                                        <td>
                                            <strong>Rp {{ number_format($hargasetelahdiskon, 0, ',', '.') }}</strong>
                                        </td>
                                        <td>{{ $o->stok }}</td>

                                        <td>
                                            <a class="btn btn-warning btn-sm" href="{{ route('barang.edit', $o->id) }}">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>

                                            <button type="button" class="btn btn-danger btn-sm"
                                                    data-toggle="modal"
                                                    data-target="#exampleModal{{ $o->id }}"
                                                    data-backdrop="static" data-keyboard="false">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Modal Delete --}}
                        @foreach ($barang as $o)
                            <div class="modal fade" id="exampleModal{{ $o->id }}" tabindex="-1"
                                 role="dialog" aria-labelledby="exampleModalLabel{{ $o->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title">Hapus Produk</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>

                                        <div class="modal-body">
                                            Apakah anda yakin akan menghapus data
                                            <strong>{{ $o->nama_barang }}</strong>?
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                Batal
                                            </button>
                                            <form action="{{ route('barang.destroy', $o->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

@endsection
