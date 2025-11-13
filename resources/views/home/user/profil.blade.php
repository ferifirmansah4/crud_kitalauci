@extends('layouts.master')

@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #7b2ff7, #f107a3); min-height: 100vh; padding: 30px 20px;">

    <section class="content-header">
        <div class="container-fluid">
            <h2 style="color: #fff; font-weight: 700;">Profil Saya</h2>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div style="background: rgba(255, 255, 255, 0.15); border-radius: 15px; padding: 30px; backdrop-filter: blur(8px); box-shadow: 0 0 15px rgba(0,0,0,0.15); color: #fff; max-width: 600px; margin: 0 auto;">
                
                <div class="text-center mb-4">
                    <img src="{{ asset('assets/img/PROFIL.jpg') }}" 
                         alt="Foto Profil" 
                         style="width: 140px; height: 140px; border-radius: 50%; border: 3px solid rgba(255, 255, 255, 0.6); object-fit: cover; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                </div>

                <h2 class="text-center mb-1" style="font-weight: 700;">{{ Auth::user()->name }}</h2>
                <p class="text-center mb-4" style="opacity: 0.8;">{{ Auth::user()->email }}</p>

                <table class="table table-transparent text-white" style="border-collapse: separate; border-spacing: 0 12px; width: 100%;">
                    <tbody>
                        <tr style="background: rgba(255, 255, 255, 0.1); border-radius: 10px;">
                            <th style="border: none; padding: 12px 20px; width: 30%; text-align: left; font-weight: 600;">Nama</th>
                            <td style="border: none; padding: 12px 20px; text-align: left;">{{ Auth::user()->name }}</td>
                        </tr>
                        <tr style="background: rgba(255, 255, 255, 0.1); border-radius: 10px;">
                            <th style="border: none; padding: 12px 20px; width: 30%; text-align: left; font-weight: 600;">Email</th>
                            <td style="border: none; padding: 12px 20px; text-align: left;">{{ Auth::user()->email }}</td>
                        </tr>
                        <tr style="background: rgba(255, 255, 255, 0.1); border-radius: 10px;">
                            <th style="border: none; padding: 12px 20px; width: 30%; text-align: left; font-weight: 600;">Role</th>
                            <td style="border: none; padding: 12px 20px; text-align: left;">{{ Auth::user()->role ?? 'User' }}</td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </section>
</div>
@endsection
