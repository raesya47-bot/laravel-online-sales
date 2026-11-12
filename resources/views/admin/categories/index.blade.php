
@extends('layouts.admin')

@section('title', 'Master Kategori')

@section('content')

    <h2>Master Kategori</h2>

    <h3>Tambah Kategori</h3>

    <form action="{{ route('admin.categories.store') }}"
          method="POST">
        @csrf

        <label>Nama Kategori</label>

        <input type="text"
               name="name"
               placeholder="Masukkan nama kategori"
               required>

        <button type="submit">Tambah Kategori</button>
    </form>

    <hr>

    <h3>Daftar Kategori</h3>

    <table border="1" cellpadding="10" cellspacing="0"
           width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Slug</th>
                <th>Jumlah Produk</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <form action="{{ route('admin.categories.update', $category) }}"
                              method="POST">
                            @csrf
                            @method('PUT')

                            <input type="text"
                                   name="name"
                                   value="{{ $category->name }}"
                                   required>

                            <button type="submit">Ubah</button>
                        </form>
                    </td>

                    <td>{{ $category->slug }}</td>

                    <td>{{ $category->products_count }}</td>

                    <td>
                        <form action="{{ route('admin.categories.destroy', $category) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        Belum ada kategori.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
