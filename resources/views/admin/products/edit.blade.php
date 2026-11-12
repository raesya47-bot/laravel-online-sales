
@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')

    <h2>Edit Produk</h2>

    <p>Ubah informasi produk berikut sesuai kebutuhan.</p>

    @include('admin.products._form')

@endsection
