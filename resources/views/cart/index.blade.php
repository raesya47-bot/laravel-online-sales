@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')

<h1>Keranjang Belanja</h1>

@if($items->isEmpty())

    <div class="card">
        <h3>Keranjang masih kosong</h3>
        <p>Silakan pilih produk terlebih dahulu.</p>

        <a href="{{ route('shop.index') }}" class="btn">
            Mulai Belanja
        </a>
    </div>

@else

    <div class="card">

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item['product']->name }}</td>

                        <td>
                            Rp{{ number_format($item['product']->price, 0, ',', '.') }}
                        </td>

                        <td>
                            <form method="POST"
                                action="{{ route('cart.update', $item['product']) }}">

                                @csrf
                                @method('PATCH')

                                <input
                                    type="number"
                                    name="quantity"
                                    min="1"
                                    max="{{ $item['product']->stock }}"
                                    value="{{ $item['quantity'] }}"
                                    style="width:70px"
                                    required>

                                <button class="btn" type="submit">
                                    Update
                                </button>
                            </form>
                        </td>

                        <td>
                            Rp{{ number_format($item['lineTotal'], 0, ',', '.') }}
                        </td>

                        <td>
                            <form method="POST"
                                action="{{ route('cart.destroy', $item['product']) }}">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger" type="submit">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

    <div class="card" style="margin-top:18px">

        <h3>
            Total Subtotal:
            Rp{{ number_format($subtotal, 0, ',', '.') }}
        </h3>

        @if(\Illuminate\Support\Facades\Route::has('checkout.index'))
            <a href="{{ route('checkout.index') }}" class="btn">
                Lanjut Checkout
            </a>
        @else
            <a href="{{ route('shop.index') }}" class="btn">
                Belanja Lagi
            </a>
        @endif

    </div>

@endif

@endsection
