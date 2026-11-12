
@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')

    <h2>Tambah Produk Baru</h2>

    <p>Silakan isi informasi produk berikut.</p>

    @include('admin.products._form')

@endsection
