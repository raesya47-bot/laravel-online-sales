
@extends('layouts.admin')

@section('title', 'Master Produk')

@section('content')

    <h2>Master Produk</h2>

    <a href="{{ route('admin.products.create') }}">
        <button type="button">+ Tambah Produk</button>
    </a>

    <hr>

    <h3>Daftar Produk</h3>

    <form action="{{ route('admin.products.index') }}" method="GET">
        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama atau SKU produk..."
        >

        <button type="submit">Cari</button>

        <a href="{{ route('admin.products.index') }}">Reset</a>
    </form>

    <br>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $products->firstItem() + $loop->index }}</td>

                    <td>
                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                width="60"
                                alt="{{ $product->name }}"
                            >
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td>{{ $product->sku }}</td>

                    <td>{{ $product->name }}</td>

                    <td>{{ $product->category->name }}</td>

                    <td>
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>

                    <td>{{ $product->stock }}</td>

                    <td>
                        @if ($product->is_active)
                            Aktif
                        @else
                            Nonaktif
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.products.edit', $product) }}">
                            <button type="button">Edit</button>
                        </a>

                        <form
                            action="{{ route('admin.products.destroy', $product) }}"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    {{ $products->links() }}

@endsection
