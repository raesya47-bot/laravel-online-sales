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

            <p>
                {{ $product->description ?? 'Tidak ada deskripsi produk.' }}
            </p>

            <h2 class="price">
                Rp{{ number_format($product->price, 0, ',', '.') }}
            </h2>

            <p>
                Stok tersedia: <strong>{{ $product->stock }}</strong>
            </p>

            @if($product->stock > 0)

                <p class="muted">Produk tersedia</p>

                @auth
                    @if(auth()->user()->role === 'customer')

                        <form method="POST"
                              action="{{ route('cart.store', $product) }}">

                            @csrf

                            <label>
                                Jumlah Pembelian

                                <input
                                    class="input"
                                    type="number"
                                    name="quantity"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    value="1"
                                    required>
                            </label>

                            <button class="btn" type="submit">
                                Tambah ke Keranjang
                            </button>

                        </form>

                    @endif
                @else

                    <p>
                        <a href="{{ route('login') }}">Login</a>
                        untuk menambahkan produk ke keranjang.
                    </p>

                @endauth

            @else

                <p class="muted">Stok produk habis.</p>

            @endif

            <div style="margin-top:20px">
                <a href="{{ route('shop.index') }}" class="btn btn-light">
                    Lihat Produk Lain
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
