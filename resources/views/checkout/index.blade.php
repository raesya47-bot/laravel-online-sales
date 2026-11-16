
@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="card">
    <h1>Checkout</h1>

    @if($errors->any())
        <div class="muted">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:25px">

            <div>
                <h3>Informasi Penerima</h3>

                <label>Nama Penerima</label>
                <input class="input" type="text"
                    name="recipient_name"
                    value="{{ old('recipient_name', auth()->user()->name) }}"
                    required>

                <label>Nomor Telepon</label>
                <input class="input" type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    required>

                <label>Alamat Pengiriman</label>
                <textarea class="input" name="address"
                    rows="4" required>{{ old('address') }}</textarea>

                <label>Pilih Ekspedisi</label>
                <select class="input" name="shipping_service_id" required>
                    <option value="">Pilih layanan ekspedisi</option>
                    @foreach($shippingServices as $service)
                        <option value="{{ $service->id }}"
                            @selected(old('shipping_service_id') == $service->id)>
                            {{ $service->courier }} -
                            {{ $service->service }}
                            (Rp{{ number_format($service->cost, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <h3>Ringkasan Pesanan</h3>

                @foreach($items as $item)
                    <div style="padding:10px 0;border-bottom:1px solid #ddd">
                        <strong>{{ $item['product']->name }}</strong>
                        <p>
                            {{ $item['quantity'] }} x
                            Rp{{ number_format($item['product']->price, 0, ',', '.') }}
                        </p>
                        <strong>
                            Rp{{ number_format($item['lineTotal'], 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach

                <h3>
                    Subtotal:
                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                </h3>

                @if($shippingServices->isEmpty())
                    <p class="muted">Belum ada layanan ekspedisi tersedia.</p>
                @else
                    <button type="submit" class="btn">
                        Buat Pesanan
                    </button>
                @endif
            </div>
        </div>
    </form>
</div>
@endsection
