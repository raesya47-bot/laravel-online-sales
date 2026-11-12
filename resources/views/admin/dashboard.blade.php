
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="card">

    <h1>Dashboard Administrator</h1>

    <p>
        Selamat datang,
        {{ auth()->user()->name }}!
    </p>

    <p>
        Anda berhasil login sebagai Administrator.
    </p>

    <hr>

    <h3>Informasi Akun</h3>

    <p>
        Nama: {{ auth()->user()->name }}
    </p>

    <p>
        Email: {{ auth()->user()->email }}
    </p>

    <p>
        Role: {{ auth()->user()->role }}
    </p>

</div>

@endsection
