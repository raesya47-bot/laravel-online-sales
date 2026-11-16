
@extends('layouts.app')

@section('title', $product->name)

@section('content')

<div class="card">

    <a href="{{ route('shop.index') }}" class="btn btn-light">
        &larr; Kembali ke Katalog
    </a>

    <div class="grid"
         style="grid-template-columns:1fr 1.3fr; margin-top:20px;">

        <div>
            @if($product->image)
                <img
                    class="thumb"
                    style="height:340px"
                    src="{{ asset('storage/'.$product->image) }}"
                    alt="{{ $product->name }}">
            @else
                <div class="thumb"
                     style="height:340px;display:flex;align-items:center;justify-content:center">
                    Gambar tidak tersedia
                </div>
            @endif
        </div>

        <div>

            <div class="muted">
                {{ $product->category?->name ?? 'Tanpa kategori' }}
                | SKU: {{ $product->sku }}
            </div>

            <h1>{{ $product->name }}</h1>

            <p>{{ $product->description ?? 'Tidak ada deskripsi produk.' }}</p>

            <h2 class="price">
                Rp{{ number_format($product->price, 0, ',', '.') }}
            </h2>

            <p>
                Stok tersedia: <strong>{{ $product->stock }}</strong>
            </p>

            @if($product->stock > 0)
                <span class="badge">Produk tersedia</span>
            @else
                <span class="muted">Stok habis</span>
            @endif

            <div style="margin-top:20px">
                <a href="{{ route('shop.index') }}" class="btn">
                    Lihat Produk Lain
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
