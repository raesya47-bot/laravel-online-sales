@extends('layouts.app')

@section('title', 'Toko Laravel')

@section('content')
    <div class="card" style="margin-bottom:20px">
        <h1>Toko Laravel</h1>

        <p>
            Selamat datang di aplikasi penjualan online.
        </p>

        <p>
            Tahap M1 mencakup registrasi, login, logout,
            dan pembatasan akses berdasarkan role.
        </p>
    </div>

    @auth
        <div class="card" style="margin-bottom:20px">
            <h2>Informasi Akun</h2>

            <p>
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>!
            </p>

            <p>
                <strong>Email:</strong>
                {{ auth()->user()->email }}
            </p>

            <p>
                <strong>Role:</strong>
                {{ auth()->user()->role }}
            </p>
        </div>

        @if(auth()->user()->isAdmin())
            <div class="card">
                <h2>Administrator</h2>

                <p>
                    Kamu masuk menggunakan akun admin.
                </p>

                <a class="btn" href="{{ route('admin.dashboard') }}">
                    Buka Dashboard Admin
                </a>
            </div>
        @else
            <div class="card" style="margin-bottom:20px">
                <h2>Halaman Pelanggan</h2>

                <p>
                    Kamu berhasil masuk sebagai pelanggan.
                    Fitur katalog produk akan dibuat pada milestone berikutnya.
                </p>
            </div>

            <div class="card">
                <h2>Pengujian M1.10</h2>

                <p>
                    Klik tombol berikut untuk menguji pembatasan akses.
                    Akun pelanggan harus mendapatkan respons 403.
                </p>

                <a class="btn" href="{{ route('admin.dashboard') }}">
                    Uji Akses Admin
                </a>
            </div>
        @endif
    @else
        <div class="card">
            <h2>Silakan Masuk</h2>

            <p>
                Login menggunakan akun yang sudah terdaftar
                atau buat akun pelanggan baru.
            </p>

            <a class="btn" href="{{ route('login') }}">
                Login
            </a>

            <a class="btn btn-light" href="{{ route('register') }}">
                Register
            </a>
        </div>
    @endauth
@endsection