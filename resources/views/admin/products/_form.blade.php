
<form
    action="{{ isset($product)
        ? route('admin.products.update', $product)
        : route('admin.products.store') }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf

    @if (isset($product))
        @method('PUT')
    @endif

    <div>
        <label>Kategori Produk</label>

        <select name="category_id" required>
            <option value="">-- Pilih Kategori --</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected(old('category_id', $product->category_id ?? '') == $category->id)
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>SKU Produk</label>

        <input
            type="text"
            name="sku"
            value="{{ old('sku', $product->sku ?? '') }}"
            required
        >
    </div>

    <br>

    <div>
        <label>Nama Produk</label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $product->name ?? '') }}"
            required
        >
    </div>

    <br>

    <div>
        <label>Deskripsi Produk</label>

        <textarea name="description" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <br>

    <div>
        <label>Harga Produk</label>

        <input
            type="number"
            name="price"
            value="{{ old('price', $product->price ?? '') }}"
            min="0"
            step="0.01"
            required
        >
    </div>

    <br>

    <div>
        <label>Gambar Produk</label>

        <input
            type="file"
            name="image"
            accept="image/jpeg,image/png,image/webp"
        >

        @if (isset($product) && $product->image)
            <p>Gambar saat ini:</p>

            <img
                src="{{ asset('storage/' . $product->image) }}"
                width="120"
                alt="{{ $product->name }}"
            >
        @endif
    </div>

    <br>

    <div>
        <label>
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', isset($product) ? $product->is_active : true))
            >
            Produk Aktif
        </label>
    </div>

    <br>

    <button type="submit">
        {{ isset($product) ? 'Simpan Perubahan' : 'Tambah Produk' }}
    </button>

    <a href="{{ route('admin.products.index') }}">
        Batal
    </a>
</form>
