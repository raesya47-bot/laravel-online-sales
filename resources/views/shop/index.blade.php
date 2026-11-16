
@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')

<h1>Katalog Produk</h1>
<p class="muted">Temukan produk yang kamu butuhkan.</p>

<div class="card" style="margin-bottom:20px">
    <form method="GET" action="{{ route('shop.index') }}" class="row">

        <label style="flex:2;min-width:180px">
            Cari Produk
            <input class="input" type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Nama produk atau SKU">
        </label>

        <label style="flex:1;min-width:150px">
            Kategori
            <select name="category">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label style="min-width:110px">
            Harga Minimum
            <input class="input" type="number"
                name="min_price"
                value="{{ request('min_price') }}"
                min="0">
        </label>

        <label style="min-width:110px">
            Harga Maksimum
            <input class="input" type="number"
                name="max_price"
                value="{{ request('max_price') }}"
                min="0">
        </label>

        <label style="min-width:140px">
            Urutkan
            <select name="sort">
                <option value="" @selected(!request('sort'))>Terbaru</option>
                <option value="price_asc" @selected(request('sort') == 'price_asc')>Harga Termurah</option>
                <option value="price_desc" @selected(request('sort') == 'price_desc')>Harga Termahal</option>
                <option value="name" @selected(request('sort') == 'name')>Nama Produk</option>
            </select>
        </label>

        <label>
            <input type="checkbox" name="ready" value="1"
                @checked(request('ready'))>
            Stok Tersedia
        </label>

        <button class="btn" type="submit">Filter Produk</button>

        <a href="{{ route('shop.index') }}" class="btn btn-light">
            Reset
        </a>

    </form>
</div>

<p class="muted">
    Total produk ditemukan: {{ $products->total() }}
</p>

<div class="grid">

    @forelse($products as $product)

        <article class="card">

            @if($product->image)
                <img class="thumb"
                    src="{{ asset('storage/'.$product->image) }}"
                    alt="{{ $product->name }}">
            @else
                <div class="thumb"
                    style="display:flex;align-items:center;justify-content:center">
                    Gambar tidak tersedia
                </div>
            @endif

            <h3>{{ $product->name }}</h3>

            <div class="muted">
                {{ $product->category?->name ?? 'Tanpa kategori' }}
            </div>

            <p class="price">
                Rp{{ number_format($product->price, 0, ',', '.') }}
            </p>

            <p>Stok: {{ $product->stock }}</p>

            <a class="btn"
                href="{{ route('shop.show', $product->slug) }}">
                Lihat Detail
            </a>

        </article>

    @empty

        <div class="card">
            Tidak ada produk yang ditemukan.
        </div>

    @endforelse

</div>

<div style="margin-top:20px">
    {{ $products->links() }}
</div>

@endsection
