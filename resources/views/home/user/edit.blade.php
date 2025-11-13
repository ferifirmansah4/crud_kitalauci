@extends('layouts.master')
@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #a445b2, #d41872, #ff0066); min-height: 100vh;">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <h2 class="text-white">Edit Data User</h2>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card" style="background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(12px); color: #fff;">
                <div class="card-body">
                    <form action="{{ route('user.update', $user->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="name"
                                   value="{{ $user->name }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email"
                                   value="{{ $user->email }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password"
                                   value="{{ $user->password }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <button type="submit" class="btn btn-warning" style="border-radius: 10px;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a class="btn btn-danger" href="{{ route('user.index') }}" style="border-radius: 10px;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
