
@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="card">
    <h1>Detail Pesanan</h1>

    <p>Kode Pesanan: <strong>{{ $order->code }}</strong></p>
    <p>Status: <strong>{{ ucfirst($order->status) }}</strong></p>
    <p>Tanggal: {{ $order->ordered_at->format('d-m-Y H:i') }}</p>

    <hr>

    <h3>Informasi Penerima</h3>
    <p>Nama: {{ $order->recipient_name }}</p>
    <p>Telepon: {{ $order->phone }}</p>
    <p>Alamat: {{ $order->address }}</p>

    <h3>Informasi Pengiriman</h3>
    <p>Ekspedisi: {{ $order->shipping_courier }}</p>
    <p>Layanan: {{ $order->shipping_service }}</p>
    <p>Estimasi: {{ $order->shipping_eta ?? '-' }}</p>

    <hr>

    <h3>Produk yang Dibeli</h3>

    @foreach($order->items as $item)
        <div style="padding:10px 0;border-bottom:1px solid #ddd">
            <strong>{{ $item->product_name }}</strong>
            <p>Jumlah: {{ $item->quantity }}</p>
            <p>Harga: Rp{{ number_format($item->price, 0, ',', '.') }}</p>
            <p>Subtotal: Rp{{ number_format($item->subtotal, 0, ',', '.') }}</p>
        </div>
    @endforeach

    <hr>

    <p>Subtotal:
        Rp{{ number_format($order->subtotal, 0, ',', '.') }}
    </p>

    <p>Ongkir:
        Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}
    </p>

    <h2>
        Total:
        Rp{{ number_format($order->grand_total, 0, ',', '.') }}
    </h2>

    <a href="{{ route('orders.index') }}" class="btn">
        Kembali ke Riwayat Pesanan
    </a>
</div>
@endsection
